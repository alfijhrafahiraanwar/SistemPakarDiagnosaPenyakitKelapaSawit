<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Riwayat;

class UserController extends Controller
{
    public function home()
    {
        return view('user.home');
    }

    public function konsultasi()
    {
        $gejala = Gejala::all();
        return view('user.konsultasi', compact('gejala'));
    }

    public function diagnosa(Request $request)
    {
        $gejalaUser = array_values(array_unique($request->gejala ?? []));
        $gejalaUser = Gejala::whereIn('id_gejala', $gejalaUser)
            ->pluck('id_gejala')
            ->all();

        if (empty($gejalaUser)) {
            return back()->with('error', 'Pilih minimal satu gejala!');
        }

        $gejalaDetail = Gejala::whereIn('id_gejala', $gejalaUser)->get();
        $jumlahGejalaDipilih = count($gejalaUser);
        $totalGejala = Gejala::count();
        $batasMinimalKecocokan = 40;

        $ruleRows = DB::table('rule as r')
            ->join('detail_rule as dr', 'r.id_rule', '=', 'dr.id_rule')
            ->join('penyakit as p', 'r.id_penyakit', '=', 'p.id_penyakit')
            ->select(
                'r.id_rule',
                'r.id_penyakit',
                'p.nama_penyakit',
                'p.solusi',
                'dr.id_gejala'
            )
            ->get()
            ->groupBy('id_rule');

        $hasilDiagnosa = $ruleRows->map(function ($items) use ($gejalaUser, $jumlahGejalaDipilih) {
            $ruleGejala = $items->pluck('id_gejala')->unique()->values();
            $gejalaCocok = $ruleGejala->intersect($gejalaUser)->values();
            $gejalaTambahan = collect($gejalaUser)->diff($ruleGejala)->values();

            $jumlahGejalaRule = $ruleGejala->count();
            $jumlahCocok = $gejalaCocok->count();
            $pembagiSkor = max($jumlahGejalaRule, $jumlahGejalaDipilih);

            return (object) [
                'id_penyakit' => $items->first()->id_penyakit,
                'nama_penyakit' => $items->first()->nama_penyakit,
                'solusi' => $items->first()->solusi,
                'gejala_rule' => $ruleGejala,
                'gejala_cocok' => $gejalaCocok,
                'gejala_tambahan' => $gejalaTambahan,
                'jumlah_gejala_rule' => $jumlahGejalaRule,
                'jumlah_cocok' => $jumlahCocok,
                'persentase_rule' => $jumlahGejalaRule > 0 ? round(($jumlahCocok / $jumlahGejalaRule) * 100, 2) : 0,
                'persentase_pilihan' => $jumlahGejalaDipilih > 0 ? round(($jumlahCocok / $jumlahGejalaDipilih) * 100, 2) : 0,
                'persentase' => $pembagiSkor > 0 ? round(($jumlahCocok / $pembagiSkor) * 100, 2) : 0,
            ];
        })
            ->filter(fn ($hasil) => $hasil->jumlah_cocok > 0)
            ->sort(function ($a, $b) {
                return [
                    $b->persentase,
                    $b->jumlah_cocok,
                    $b->persentase_rule,
                ] <=> [
                    $a->persentase,
                    $a->jumlah_cocok,
                    $a->persentase_rule,
                ];
            })
            ->values();

        $hasilUtama = $hasilDiagnosa->first();
        $penyakit = ($hasilUtama && $hasilUtama->persentase >= $batasMinimalKecocokan)
            ? Penyakit::where('id_penyakit', $hasilUtama->id_penyakit)->first()
            : null;

        $pesanDiagnosa = null;
        if (!$hasilUtama) {
            $pesanDiagnosa = 'Tidak ada rule yang memiliki kecocokan dengan gejala yang dipilih.';
        } elseif ($hasilUtama->persentase < $batasMinimalKecocokan) {
            $pesanDiagnosa = 'Gejala yang dipilih belum cukup sesuai dengan rule penyakit yang tersedia.';
        } elseif ($jumlahGejalaDipilih === $totalGejala) {
            $pesanDiagnosa = 'Anda memilih semua gejala, sehingga hasil perlu ditinjau kembali. Pilih hanya gejala yang benar-benar dialami agar diagnosa lebih akurat.';
        } elseif ($hasilUtama->gejala_tambahan->isNotEmpty()) {
            $pesanDiagnosa = 'Beberapa gejala yang dipilih tidak termasuk dalam rule penyakit utama, tetapi sistem menampilkan hasil dengan kecocokan tertinggi.';
        }

        if (Auth::check()) {
            Riwayat::create([
                'user_id' => Auth::id(),
                'nama' => Auth::user()->name,
                'penyakit' => $penyakit ? $penyakit->nama_penyakit . ' (' . $hasilUtama->persentase . '%)' : 'Tidak ditemukan',
                'gejala' => implode(',', $gejalaUser)
            ]);
        }

        return view('user.hasil', compact(
            'penyakit',
            'gejalaDetail',
            'hasilUtama',
            'hasilDiagnosa',
            'pesanDiagnosa',
            'batasMinimalKecocokan'
        ));
    }

    public function riwayat()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('info', 'Silakan login terlebih dahulu untuk melihat riwayat konsultasi.');
        }

        $data = Riwayat::where('user_id', Auth::id())->latest()->get();
        $gejalaMap = Gejala::pluck('nama_gejala', 'id_gejala');

        $data->each(function ($riwayat) use ($gejalaMap) {
            $riwayat->gejala_nama = $this->namaGejalaRiwayat($riwayat->gejala, $gejalaMap);
        });

        return view('user.riwayat', compact('data'));
    }

    public function detailRiwayat($id)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('info', 'Silakan login terlebih dahulu untuk melihat detail riwayat konsultasi.');
        }

        $data = Riwayat::where('user_id', Auth::id())->findOrFail($id);
        $gejalaMap = Gejala::pluck('nama_gejala', 'id_gejala');
        $gejala = $this->namaGejalaRiwayat($data->gejala, $gejalaMap);
        $namaPenyakit = trim(preg_replace('/\s+\([^)]*%\)$/', '', $data->penyakit));
        $persentase = null;

        if (preg_match('/\(([^)]+%)\)$/', $data->penyakit, $matches)) {
            $persentase = $matches[1];
        }

        $penyakitDetail = $namaPenyakit !== 'Tidak ditemukan'
            ? Penyakit::where('nama_penyakit', $namaPenyakit)->first()
            : null;
        $statusHasil = $namaPenyakit === 'Tidak ditemukan'
            ? 'Tidak ditemukan penyakit yang cukup sesuai'
            : 'Diagnosis tersimpan';

        return view('user.detail_riwayat', compact(
            'data',
            'gejala',
            'persentase',
            'penyakitDetail',
            'statusHasil'
        ));
    }

    public function destroyRiwayat($id)
    {
        Riwayat::where('user_id', Auth::id())->findOrFail($id)->delete();

        return redirect('/riwayat')->with('success', 'Riwayat konsultasi berhasil dihapus.');
    }

    private function namaGejalaRiwayat($gejala, $gejalaMap)
    {
        return collect(explode(',', $gejala))
            ->map(fn ($id) => trim($id))
            ->filter()
            ->map(fn ($id) => $gejalaMap[$id] ?? $id)
            ->values();
    }

    public function akun()
    {
        $user = Auth::user();
        $jumlahRiwayat = Riwayat::where('user_id', $user->id)->count();

        return view('user.akun', compact('user', 'jumlahRiwayat'));
    }

    public function editProfil()
    {
        $user = Auth::user();

        return view('user.edit_profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'confirmed', 'min:6'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect('/akun')->with('success', 'Profil berhasil diperbarui.');
    }

    public function informasi()
    {
        $data = Penyakit::all();
        return view('user.informasi', compact('data'));
    }
}
