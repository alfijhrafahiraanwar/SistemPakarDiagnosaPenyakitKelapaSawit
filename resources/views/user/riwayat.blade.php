@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Riwayat Konsultasi</h1>
    <p class="page-subtitle">
        Daftar konsultasi yang pernah dilakukan tersimpan di sini agar hasil diagnosis dapat ditinjau kembali.
    </p>

    @if(session('success'))
        <p class="success-note">{{ session('success') }}</p>
    @endif

    <div class="card panel-wide">
        <div class="toolbar">
            <div>
                Lihat
                <select aria-label="Jumlah data">
                    <option>10</option>
                    <option>25</option>
                </select>
                Data
            </div>

            <div>
                Cari <input type="text" id="riwayatSearch" placeholder="Nama, tanggal, penyakit">
            </div>
        </div>

        <div class="table-wrap">
            <table id="riwayatTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Penyakit</th>
                        <th>Gejala</th>
                        <th class="table-actions">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $index => $d)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->created_at->format('d/m/Y') }}</td>
                        <td>{{ $d->penyakit }}</td>
                        <td>
                            <ul class="compact-list">
                                @foreach($d->gejala_nama as $gejala)
                                    <li>{{ $gejala }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="table-actions">
                            <a href="/riwayat/{{ $d->id }}" class="btn btn-small">Detail</a>
                            <form method="POST" action="/riwayat/{{ $d->id }}/delete" class="inline-form">
                                @csrf
                                <button type="submit" class="icon-btn icon-btn-danger" aria-label="Hapus riwayat" title="Hapus" onclick="return confirm('Hapus riwayat konsultasi ini?')">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">Belum ada riwayat konsultasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p id="riwayatNoData" class="error-note" style="display:none; margin-top:16px;">Data riwayat tidak ditemukan.</p>
    </div>
</section>

<script>
    const riwayatSearch = document.getElementById('riwayatSearch');
    const riwayatRows = document.querySelectorAll('#riwayatTable tbody tr');
    const riwayatNoData = document.getElementById('riwayatNoData');

    if (riwayatSearch) {
        riwayatSearch.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            let found = false;

            riwayatRows.forEach(function (row) {
                const match = row.innerText.toLowerCase().includes(keyword);
                row.style.display = match ? '' : 'none';
                found = found || match;
            });

            riwayatNoData.style.display = found ? 'none' : 'block';
        });
    }
</script>

@endsection
