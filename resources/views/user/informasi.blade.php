@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Informasi Penyakit</h1>
    <p class="page-subtitle">
        Kenali daftar penyakit kelapa sawit yang tersedia di basis pengetahuan sistem.
    </p>

    <div class="information-panel panel-wide">
        <div class="toolbar">
            <div class="search-field">
                <input type="text" id="searchInput" placeholder="Inisial atau nama penyakit" aria-label="Cari penyakit">
                <span class="search-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M16.5 16.5 21 21"></path>
                    </svg>
                </span>
            </div>
        </div>

        <div class="disease-grid" id="diseaseGrid">
            @foreach($data as $d)
                <article class="disease-card" data-search="{{ strtolower($d->id_penyakit . ' ' . $d->nama_penyakit . ' ' . ($d->deskripsi ?? '') . ' ' . ($d->solusi ?? '')) }}">
                    @if($d->gambar)
                        <img class="disease-card-image" src="{{ asset('images/' . $d->gambar) }}" alt="Gambar {{ $d->nama_penyakit }}">
                    @else
                        <div class="disease-card-image placeholder-image">Gambar belum tersedia</div>
                    @endif
                    <span class="table-code disease-card-code">{{ $d->id_penyakit }}</span>
                    <div class="disease-card-body">
                        <h3>{{ $d->nama_penyakit }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($d->deskripsi ?? 'Deskripsi penyakit belum tersedia.', 110) }}</p>
                        <a href="#detailBox" class="disease-read-more" onclick='showDetail(@json($d)); return false;'>Lihat selengkapnya</a>
                    </div>
                </article>
            @endforeach
        </div>
        <p id="noData" class="error-note search-empty" hidden>Data penyakit tidak ditemukan.</p>
    </div>

    <section class="disease-detail panel-wide" id="detailBox" hidden>
        <div class="disease-detail-media">
            <img id="gambar" class="disease-detail-image" hidden alt="Gambar penyakit">
            <div id="gambarPlaceholder" class="disease-detail-image placeholder-image">Gambar belum tersedia</div>
            <span class="disease-detail-badge" id="kodePenyakit"></span>
        </div>

        <div class="disease-detail-content">
            <div class="disease-detail-head">
                <p class="profile-label">Detail Penyakit</p>
                <h2 id="namaPenyakit"></h2>
                <p>Informasi singkat penyakit kelapa sawit dan langkah penanganan awal.</p>
            </div>

            <div class="disease-detail-grid">
                <div class="disease-detail-section">
                    <span>Deskripsi</span>
                    <p id="deskripsi"></p>
                </div>

                <div class="disease-detail-section">
                    <span>Solusi</span>
                    <p id="solusi"></p>
                </div>
            </div>

            <div class="disease-detail-actions">
                <a href="/konsultasi" class="btn">Mulai Konsultasi</a>
            </div>
        </div>
    </section>
</section>

<script>
function showDetail(data) {
    document.getElementById("detailBox").hidden = false;
    document.getElementById("kodePenyakit").innerText = data.id_penyakit;
    document.getElementById("namaPenyakit").innerText = data.nama_penyakit;
    document.getElementById("deskripsi").innerText = data.deskripsi ?? 'Deskripsi penyakit belum tersedia.';
    document.getElementById("solusi").innerText = data.solusi ?? 'Solusi penanganan belum tersedia.';

    let img = document.getElementById("gambar");
    let placeholder = document.getElementById("gambarPlaceholder");

    if (data.gambar) {
        img.src = "/images/" + data.gambar;
        img.hidden = false;
        placeholder.hidden = true;
    } else {
        img.hidden = true;
        placeholder.hidden = false;
    }

    document.getElementById("detailBox").scrollIntoView({
        behavior: "smooth"
    });
}

document.getElementById("searchInput").addEventListener("input", function() {
    let input = this.value.toLowerCase();
    let cards = document.querySelectorAll("#diseaseGrid .disease-card");
    let found = false;

    cards.forEach(function(card) {
        let text = card.dataset.search;
        let match = text.includes(input);
        card.style.display = match ? "" : "none";
        found = found || match;
    });

    document.getElementById("noData").hidden = found;
});
</script>

@endsection
