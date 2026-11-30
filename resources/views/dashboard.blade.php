<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="siswa-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">Dashboard</h1>
                <p class="siswa-subtitle">Halo, {{ Auth::user()->name }}. Berikut rangkuman data saat ini.</p>
            </div>
        </div>

        <div class="stats-grid">
            {{-- Card 1: Total Siswa --}}
            <a href="{{ route('siswa.index') }}" class="stat-card">
                <span class="stat-label">Total Siswa</span>
                <span class="stat-value">{{ $totalSiswa }}</span>
                <span class="stat-link">Lihat data siswa →</span>
            </a>

            {{-- Card 2: Total Obat --}}
            <a href="{{ route('obat.index') }}" class="stat-card">
                <span class="stat-label">Total Obat</span>
                <span class="stat-value">{{ $totalObat }}</span>
                <span class="stat-link">Lihat stok obat →</span>
            </a>

            {{-- Card 3: Total Kunjungan --}}
            <a href="{{ route('kunjungan.index') }}" class="stat-card">
                <span class="stat-label">Total Kunjungan</span>
                <span class="stat-value">{{ $totalKunjungan }}</span>
                <span class="stat-link">Lihat riwayat kunjungan →</span>
            </a>
        </div>

        
    </section>
</x-app-layout>