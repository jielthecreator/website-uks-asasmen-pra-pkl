<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="form-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">{{ isset($obat) ? 'Edit Data Obat' : 'Tambah Data Obat' }}</h1>
                <p class="siswa-subtitle">
                    {{ isset($obat) ? 'Perbarui informasi obat di bawah ini.' : 'Isi formulir untuk menambahkan data obat baru.' }}
                </p>
            </div>
            <a href="{{ route('obat.index') }}" class="btn-aksi btn-batal">← Kembali</a>
        </div>

        <div class="form-card">
            @if ($errors->any())
                <div style="background-color: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.85rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($obat) ? route('obat.update', $obat->id) : route('obat.store') }}"
                  method="POST"
                  class="siswa-form">
                @csrf
                @if (isset($obat))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama_obat" class="form-label">Nama Obat</label>
                    <input type="text" id="nama_obat" name="nama_obat" class="form-input"
                           value="{{ old('nama_obat', $obat->nama_obat ?? '') }}"
                           placeholder="Masukkan nama obat" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" id="kategori" name="kategori" class="form-input"
                               value="{{ old('kategori', $obat->kategori ?? '') }}"
                               placeholder="Contoh: Obat pilek" required>
                    </div>

                    <div class="form-group">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" id="satuan" name="satuan" class="form-input"
                               value="{{ old('satuan', $obat->satuan ?? '') }}"
                               placeholder="Contoh: Tablet / Botol / Strip" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jumlah_stok" class="form-label">Jumlah Stok</label>
                        <input type="number" id="jumlah_stok" name="jumlah_stok" class="form-input"
                               min="0"
                               value="{{ old('jumlah_stok', $obat->jumlah_stok ?? '') }}"
                               placeholder="Contoh: 10" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                        <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" class="form-input"
                               value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa ?? '') }}"
                               required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-aksi btn-tambah">
                        {{ isset($obat) ? 'Update' : 'Simpan' }}
                    </button>

                    <a href="{{ route('obat.index') }}" class="btn-aksi btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>