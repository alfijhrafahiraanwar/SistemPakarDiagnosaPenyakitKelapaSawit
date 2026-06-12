<?php

namespace App\Http\Controllers;

use App\Models\DetailRule;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Riwayat;
use App\Models\Rule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule as ValidationRule;

class AdminController extends Controller
{
    private function authorizeAdmin()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('info', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (!Auth::user()->is_admin) {
            abort(403, 'Anda tidak memiliki akses ke halaman admin.');
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.dashboard', [
            'jumlahPenyakit' => Penyakit::count(),
            'jumlahGejala' => Gejala::count(),
            'jumlahRule' => Rule::count(),
            'jumlahRiwayat' => Riwayat::count(),
            'jumlahUser' => User::where('is_admin', false)->count(),
        ]);
    }

    public function penyakit()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.penyakit.index', ['data' => Penyakit::orderBy('id_penyakit')->get()]);
    }

    public function createPenyakit()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.penyakit.form', ['penyakit' => null]);
    }

    public function storePenyakit(Request $request)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'id_penyakit' => ['required', 'string', 'max:20', 'unique:penyakit,id_penyakit'],
            'nama_penyakit' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'solusi' => ['required', 'string'],
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePenyakitImage($request, $data['id_penyakit']);
        }

        Penyakit::create($data);

        return redirect('/admin/penyakit')->with('success', 'Data penyakit berhasil ditambahkan.');
    }

    public function editPenyakit($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.penyakit.form', ['penyakit' => Penyakit::findOrFail($id)]);
    }

    public function updatePenyakit(Request $request, $id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $penyakit = Penyakit::findOrFail($id);
        $data = $request->validate([
            'nama_penyakit' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'solusi' => ['required', 'string'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deletePenyakitImage($penyakit->gambar);
            $data['gambar'] = $this->storePenyakitImage($request, $penyakit->id_penyakit);
        }

        $penyakit->update($data);

        return redirect('/admin/penyakit')->with('success', 'Data penyakit berhasil diperbarui.');
    }

    public function destroyPenyakit($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $penyakit = Penyakit::findOrFail($id);
        $this->deletePenyakitImage($penyakit->gambar);
        $penyakit->delete();

        return redirect('/admin/penyakit')->with('success', 'Data penyakit berhasil dihapus.');
    }

    private function storePenyakitImage(Request $request, string $idPenyakit): string
    {
        $directory = public_path('images/penyakit');
        File::ensureDirectoryExists($directory);

        $file = $request->file('gambar');
        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '-', $idPenyakit);
        $filename = $safeId . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'penyakit/' . $filename;
    }

    private function deletePenyakitImage(?string $gambar): void
    {
        if (!$gambar) {
            return;
        }

        $path = public_path('images/' . $gambar);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function gejala()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.gejala.index', ['data' => Gejala::orderBy('id_gejala')->get()]);
    }

    public function createGejala()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.gejala.form', ['gejala' => null]);
    }

    public function storeGejala(Request $request)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'id_gejala' => ['required', 'string', 'max:20', 'unique:gejala,id_gejala'],
            'nama_gejala' => ['required', 'string', 'max:255'],
        ]);

        Gejala::create($data);

        return redirect('/admin/gejala')->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function editGejala($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.gejala.form', ['gejala' => Gejala::findOrFail($id)]);
    }

    public function updateGejala(Request $request, $id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $gejala = Gejala::findOrFail($id);
        $data = $request->validate([
            'nama_gejala' => ['required', 'string', 'max:255'],
        ]);

        $gejala->update($data);

        return redirect('/admin/gejala')->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroyGejala($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        Gejala::findOrFail($id)->delete();

        return redirect('/admin/gejala')->with('success', 'Data gejala berhasil dihapus.');
    }

    public function rule()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = Rule::join('penyakit', 'rule.id_penyakit', '=', 'penyakit.id_penyakit')
            ->select('rule.*', 'penyakit.nama_penyakit')
            ->orderBy('rule.id_rule')
            ->get();

        return view('admin.rule.index', compact('data'));
    }

    public function createRule()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.rule.form', [
            'rule' => null,
            'penyakit' => Penyakit::orderBy('nama_penyakit')->get(),
            'gejala' => Gejala::orderBy('id_gejala')->get(),
            'gejalaTerpilih' => [],
        ]);
    }

    public function storeRule(Request $request)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'id_penyakit' => ['required', 'exists:penyakit,id_penyakit'],
            'gejala' => ['required', 'array', 'min:1'],
            'gejala.*' => ['required', 'exists:gejala,id_gejala'],
        ]);

        $data['gejala'] = array_values(array_unique($data['gejala']));

        if ($this->ruleDuplikat($data['id_penyakit'], $data['gejala'])) {
            return back()
                ->withInput()
                ->withErrors(['gejala' => 'Rule dengan penyakit dan kombinasi gejala yang sama sudah ada.']);
        }

        DB::transaction(function () use ($data) {
            $rule = Rule::create(['id_penyakit' => $data['id_penyakit']]);

            foreach ($data['gejala'] as $idGejala) {
                DetailRule::create([
                    'id_rule' => $rule->id_rule,
                    'id_gejala' => $idGejala,
                ]);
            }
        });

        return redirect('/admin/rule')->with('success', 'Rule berhasil ditambahkan.');
    }

    public function editRule($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $rule = Rule::findOrFail($id);

        return view('admin.rule.form', [
            'rule' => $rule,
            'penyakit' => Penyakit::orderBy('nama_penyakit')->get(),
            'gejala' => Gejala::orderBy('id_gejala')->get(),
            'gejalaTerpilih' => DetailRule::where('id_rule', $id)->pluck('id_gejala')->all(),
        ]);
    }

    public function updateRule(Request $request, $id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $rule = Rule::findOrFail($id);
        $data = $request->validate([
            'id_penyakit' => ['required', 'exists:penyakit,id_penyakit'],
            'gejala' => ['required', 'array', 'min:1'],
            'gejala.*' => ['required', 'exists:gejala,id_gejala'],
        ]);

        $data['gejala'] = array_values(array_unique($data['gejala']));

        if ($this->ruleDuplikat($data['id_penyakit'], $data['gejala'], $rule->id_rule)) {
            return back()
                ->withInput()
                ->withErrors(['gejala' => 'Rule dengan penyakit dan kombinasi gejala yang sama sudah ada.']);
        }

        DB::transaction(function () use ($rule, $data) {
            $rule->update(['id_penyakit' => $data['id_penyakit']]);
            DetailRule::where('id_rule', $rule->id_rule)->delete();

            foreach ($data['gejala'] as $idGejala) {
                DetailRule::create([
                    'id_rule' => $rule->id_rule,
                    'id_gejala' => $idGejala,
                ]);
            }
        });

        return redirect('/admin/rule')->with('success', 'Rule berhasil diperbarui.');
    }

    public function destroyRule($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        Rule::findOrFail($id)->delete();

        return redirect('/admin/rule')->with('success', 'Rule berhasil dihapus.');
    }

    private function ruleDuplikat(string $idPenyakit, array $gejala, ?int $abaikanRuleId = null): bool
    {
        sort($gejala);

        $rules = Rule::where('id_penyakit', $idPenyakit)
            ->when($abaikanRuleId, fn ($query) => $query->where('id_rule', '!=', $abaikanRuleId))
            ->pluck('id_rule');

        foreach ($rules as $idRule) {
            $gejalaRule = DetailRule::where('id_rule', $idRule)
                ->pluck('id_gejala')
                ->unique()
                ->values()
                ->all();
            sort($gejalaRule);

            if ($gejalaRule === $gejala) {
                return true;
            }
        }

        return false;
    }

    public function riwayat()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = Riwayat::leftJoin('users', 'riwayat.user_id', '=', 'users.id')
            ->select('riwayat.*', 'users.name as nama_user', 'users.email')
            ->latest('riwayat.created_at')
            ->get();

        return view('admin.riwayat.index', compact('data'));
    }

    public function destroyRiwayat($id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        Riwayat::findOrFail($id)->delete();

        return redirect('/admin/riwayat')->with('success', 'Riwayat konsultasi berhasil dihapus.');
    }

    public function users()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $users = User::orderByDesc('is_admin')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, $id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'role' => ['required', ValidationRule::in(['admin', 'user'])],
        ]);

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.');
        }

        $user->is_admin = $data['role'] === 'admin';
        $user->save();

        return redirect('/admin/users')->with('success', 'Role user berhasil diperbarui.');
    }

    public function updateUserStatus(Request $request, $id)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan dari halaman ini.');
        }

        $user->is_active = (bool) $data['is_active'];
        $user->save();

        return redirect('/admin/users')->with('success', 'Status akun berhasil diperbarui.');
    }

    public function profil()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.profil.index', ['user' => Auth::user()]);
    }

    public function editProfil()
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        return view('admin.profil.edit', ['user' => Auth::user()]);
    }

    public function updateProfil(Request $request)
    {
        if ($redirect = $this->authorizeAdmin()) {
            return $redirect;
        }

        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                ValidationRule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'confirmed', 'min:6'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect('/admin/profil')->with('success', 'Profil admin berhasil diperbarui.');
    }
}
