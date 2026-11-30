<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="form-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">{{ isset($siswa) ? 'Tambah Data Obat' : 'Tambah Data Siswa' }}</h1>
                <p class="siswa-subtitle">
                    {{ isset($siswa) ? 'Perbarui informasi obat di bawah ini.' : 'Isi formulir untuk menambahkan data obat baru.' }}
                </p>
            </div>
            <a href="{{ route('siswa.index') }}" class="btn-aksi btn-batal">← Kembali</a>
        </div>

        <div class="form-card">
            <form action="{{ isset($obat) ? route('obat.update', $obat->id) : route('obat.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="siswa-form">

                @csrf
                @if (isset($siswa))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama obat" class="form-label">Nama Obat</label>
                    <input type="text" id="nama" name="nama" class="form-input"
                           value="{{ old('nama', $obat->nama_obat ?? '') }}"
                           placeholder="Masukkan nama obat" required>
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label for="Kategori" class="form-label">Kategori</label>
                        <input type="text" id="Kategori" name="Kategori" class="form-input"
                               value="{{ old('Kategori', $obat->kategori ?? '') }}"
                               placeholder="Contoh: Obat pilek" required>
                    </div>

                    <div class="form-group">
                        <label for="jurusan" class="form-label">Satuan  </label>
                        <input type="text" id="jurusan" name="jurusan" class="form-input"
                               value="{{ old('jurusan', $obat->satuan ?? '') }}"
                               placeholder="Contoh: RPL" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="no_hp" class="form-label">Jumlah Stok</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-input"
                               value="{{ old('no_hp', $obat->no_hp ?? '') }}"
                               placeholder="contoh:1" required>
                    </div>

                 
                    <div class="form-group">
                        <label for="Tanggal Kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                        <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" class="form-input"
                               value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa ?? '') }}"
                               placeholder="8/12/207" required>
                    
                   
                </div>

              

                <div class="form-actions">
                    <button type="submit" class="btn-aksi btn-tambah">
                        {{ isset($siswa) ? 'Update' : 'Simpan' }}
                    </button>

                    @if (isset($siswa))
                        <a href="{{ route('siswa.index') }}" class="btn-aksi btn-batal">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </section>
</x-app-layout>