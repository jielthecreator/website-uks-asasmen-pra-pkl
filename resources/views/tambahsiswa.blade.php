<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="form-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">{{ isset($siswa) ? 'Tambah Data Siswa' : 'Tambah Data Siswa' }}</h1>
                <p class="siswa-subtitle">
                    {{ isset($siswa) ? 'Perbarui informasi siswa di bawah ini.' : 'Isi formulir untuk menambahkan data siswa baru.' }}
                </p>
            </div>
            <a href="{{ route('siswa.index') }}" class="btn-aksi btn-batal">← Kembali</a>
        </div>

        <div class="form-card">
            <form action="{{ isset($siswa) ? route('siswa.update', $siswa->id) : route('siswa.store') }}" method="POST" class="siswa-form">
                @csrf
                @if (isset($siswa))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" id="nama" name="nama" class="form-input"
                           value="{{ old('nama', $siswa->nama ?? '') }}"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" id="kelas" name="kelas" class="form-input"
                               value="{{ old('kelas', $siswa->kelas ?? '') }}"
                               placeholder="Contoh: XI" required>
                    </div>

                    <div class="form-group">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" id="jurusan" name="jurusan" class="form-input"
                               value="{{ old('jurusan', $siswa->jurusan ?? '') }}"
                               placeholder="Contoh: RPL" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="no_hp" class="form-label">No. HP</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-input"
                               value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
                               placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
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