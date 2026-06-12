@extends('layouts.app')

@section('content')

<section class="page-section consultation-section">
    <h1 class="page-title">Konsultasi</h1>
    <p class="page-subtitle">
        Pilih gejala yang terlihat pada tanaman kelapa sawit. Semakin sesuai pilihan gejala, semakin baik hasil diagnosisnya.
    </p>

    @if(session('error'))
        <p class="error-note">{{ session('error') }}</p>
    @endif

    <div class="card consultation-card">
        <form method="POST" action="/diagnosa">
            @csrf

            <div class="consultation-head">
                <div>
                    <p class="profile-label">Form Konsultasi</p>
                    <h2>Pilih Gejala Tanaman Sawit</h2>
                </div>
                <div class="consultation-count" id="gejala-count">0 dipilih</div>
            </div>

            <div class="check-grid">
                @foreach($gejala as $g)
                    <label class="check-item">
                        <input type="checkbox" name="gejala[]" value="{{ $g->id_gejala }}" class="gejala-checkbox">
                        <span class="check-box" aria-hidden="true"></span>
                        <span>{{ $g->nama_gejala }}</span>
                    </label>
                @endforeach
            </div>

            <div class="consultation-status">
                <p id="info-gejala">Belum ada gejala yang dipilih.</p>
            </div>
            <p id="warning-gejala" class="warning-note" style="display:none;">
                Anda memilih semua gejala. Sebaiknya pilih hanya gejala yang benar-benar dialami agar hasil lebih akurat.
            </p>

            <div class="consultation-actions">
                <button type="submit" class="btn" id="btn-diagnosa" disabled>Mulai Diagnosa</button>
            </div>
        </form>
    </div>
</section>

<script>
    const checkboxes = document.querySelectorAll('.gejala-checkbox');
    const infoGejala = document.getElementById('info-gejala');
    const warningGejala = document.getElementById('warning-gejala');
    const btnDiagnosa = document.getElementById('btn-diagnosa');
    const gejalaCount = document.getElementById('gejala-count');

    function updatePilihanGejala() {
        const total = checkboxes.length;
        const dipilih = document.querySelectorAll('.gejala-checkbox:checked').length;

        infoGejala.innerText = dipilih > 0
            ? dipilih + ' gejala dipilih.'
            : 'Belum ada gejala yang dipilih.';

        gejalaCount.innerText = dipilih + ' dipilih';
        warningGejala.style.display = dipilih === total ? 'flex' : 'none';
        btnDiagnosa.disabled = dipilih === 0;
    }

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', updatePilihanGejala);
    });

    updatePilihanGejala();
</script>

@endsection
