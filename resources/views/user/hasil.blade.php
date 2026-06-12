@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Hasil Diagnosa</h1>

    @if($pesanDiagnosa)
        <div class="warning-note">
            {{ $pesanDiagnosa }}
        </div>
    @endif

    @if($penyakit && $hasilUtama)
    <div class="card panel-wide">
        <div class="result-grid">
            <div class="result-label">Penyakit</div>
            <div class="result-value"><strong>{{ $penyakit->nama_penyakit }}</strong></div>

            <div class="result-label">Kecocokan</div>
            <div class="result-value">{{ $hasilUtama->persentase }}% ({{ $hasilUtama->jumlah_cocok }} dari {{ $hasilUtama->jumlah_gejala_rule }} gejala rule terpenuhi)</div>

            <div class="result-label">Gejala yang Dipilih</div>
            <div class="result-value">
                <ul>
                    @foreach($gejalaDetail as $g)
                        <li>{{ $g->nama_gejala }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="result-label">Hasil Alternatif</div>
            <div class="result-value">{{ $penyakit->nama_penyakit }}</div>

            <div class="result-label">Solusi</div>
            <div class="result-value">{{ $penyakit->solusi }}</div>
        </div>
    </div>
    @else
    <div class="card panel-wide">
        <h2 style="color:#9f2d20; margin-top:0;">Tidak ditemukan penyakit yang cukup sesuai</h2>
        <p class="status-note">Silakan ulangi konsultasi dan pilih gejala yang benar-benar dialami tanaman.</p>
    </div>
    @endif

    @if($hasilDiagnosa->isNotEmpty())
    <div class="card panel-wide" style="margin-top:28px;">
        <h3 style="margin-top:0;">Kandidat Diagnosa Terdekat</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Penyakit</th>
                        <th>Gejala Cocok</th>
                        <th>Kecocokan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasilDiagnosa->take(5) as $hasil)
                        <tr>
                            <td>{{ $hasil->nama_penyakit }}</td>
                            <td>{{ $hasil->jumlah_cocok }} / {{ $hasil->jumlah_gejala_rule }}</td>
                            <td>{{ $hasil->persentase }}%</td>
                            <td>
                                @if($hasil->persentase >= 80)
                                    Sangat sesuai
                                @elseif($hasil->persentase >= 60)
                                    Cukup sesuai
                                @elseif($hasil->persentase >= $batasMinimalKecocokan)
                                    Kurang sesuai
                                @else
                                    Belum cukup sesuai
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div style="text-align:center; margin-top:28px;">
        <a href="/konsultasi" class="btn">Konsultasi Ulang</a>
    </div>
</section>

@endsection
