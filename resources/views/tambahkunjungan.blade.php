<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="form-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">{{ isset($kunjungan) ? 'Edit Data Kunjungan' : 'Tambah Data Kunjungan' }}</h1>
                <p class="siswa-subtitle">
                    {{ isset($kunjungan) ? 'Perbarui catatan kunjungan UKS siswa.' : 'Catat kunjungan siswa dan obat yang diberikan.' }}
                </p>
            </div>
            <a href="{{ route('kunjungan.index') }}" class="btn-aksi btn-batal">← Kembali</a>
        </div>

        <div class="form-card">
            {{-- Menampilkan pesan error validasi jika ada input yang gagal --}}
            @if ($errors->any())
                <div style="background-color: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.85rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($kunjungan) ? route('kunjungan.update', $kunjungan->id) : route('kunjungan.store') }}" method="POST" class="siswa-form">
                @csrf
                @if (isset($kunjungan))
                    @method('PUT')
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="siswa_id" class="form-label">Nama Siswa</label>
                        <select id="siswa_id" name="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->id }}"
                                    {{ old('siswa_id', $kunjungan->siswa_id ?? '') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama }} ({{ $siswa->kelas }} {{ $siswa->jurusan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-input"
                               value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan ?? date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="obat_id" class="form-label">Obat yang Diberikan</label>
                        <select id="obat_id" name="obat_id" class="form-select" required>
                            <option value="">-- Pilih Obat --</option>
                            @foreach ($obats as $obat)
                                <option value="{{ $obat->id }}"
                                    {{ old('obat_id', $kunjungan->obat_id ?? '') == $obat->id ? 'selected' : '' }}>
                                    {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_obat" class="form-label">Jumlah Obat</label>
                        <input type="number" id="jumlah_obat" name="jumlah_obat" class="form-input"
                               min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}"
                               placeholder="Contoh: 1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keluhan" class="form-label">Keluhan</label>
                    <textarea id="keluhan" name="keluhan" rows="3" class="form-input"
                              placeholder="Tuliskan keluhan siswa..." required>{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-aksi btn-tambah">
                        {{ isset($kunjungan) ? 'Update Kunjungan' : 'Simpan Kunjungan' }}
                    </button>

                    <a href="{{ route('kunjungan.index') }}" class="btn-aksi btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>