@extends('layouts.app')

@section('content')

<section class="hero">
    <div class="hero-inner">
        <div class="hero-copy hero-card">
            <p class="eyebrow">Sistem Pakar Diagnosa Penyakit Kelapa Sawit</p>
            <h1>Deteksi penyakit sawit berdasarkan gejala tanaman.</h1>
            <p>
                SawitCare membantu petani dan pengelola kebun mengenali kemungkinan penyakit kelapa sawit,
                melihat tingkat kecocokan gejala, dan mendapatkan saran penanganan awal yang mudah dipahami.
            </p>
            <a href="/konsultasi" class="btn">Mulai Konsultasi</a>
        </div>
    </div>
</section>

<section class="page-section home-steps">
    <h2 class="page-title">Cari Tahu Penyakit di Tanaman Sawit</h2>
    <p class="page-subtitle">
        Ikuti tiga langkah sederhana untuk membaca kondisi tanaman dan melihat rekomendasi penanganannya.
    </p>

    <div class="feature-grid">
        <article class="feature-card">
            <div class="feature-icon">1</div>
            <h3>Daftar atau Login</h3>
            <p>Buat akun agar hasil konsultasi tersimpan dan dapat dilihat kembali pada halaman riwayat.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">2</div>
            <h3>Pilih Gejala</h3>
            <p>Pilih gejala yang benar-benar terlihat pada tanaman supaya proses diagnosis menjadi lebih akurat.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">3</div>
            <h3>Lihat Hasil dan Solusi</h3>
            <p>Sistem menampilkan kemungkinan penyakit, kecocokan gejala, dan solusi awal yang bisa dilakukan.</p>
        </article>
    </div>
</section>

@endsection
