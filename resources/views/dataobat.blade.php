<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    <section class="siswa-section">
        <div class="siswa-header">
            <div>
                <h1 class="siswa-title">Data Siswa</h1>
                <p class="siswa-subtitle">Daftar siswa terdaftar beserta pengelolaan data.</p>
            </div>
            <a href="{{ route('siswa.create') }}" class="btn-aksi btn-tambah">+ Tambah Siswa</a>
        </div>

        <div class="table-card">
            <table class="siswa-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $obat)
                    <tr>
                        <td class="cell-gambar">
                            <img src="{{ asset('images/obat.jpg') }}" alt="Gambar Obat" class="gambar-siswa">
                        </td>
                        <td class="cell-nama">{{ $obat->nama_obat }}</td>
                        <td>
                            <span class="badge-kelas">{{ $obat->kategori }}</span>
                        </td>
                        <td>{{ $obat->jumlah_stok }}</td>
                        <td class="cell-mono">{{ $obat->satuan }}</td>
                        <td>
                            <div class="action-group">
                                
                                <a href="{{ route('obat.edit', $obat->id) }}" class="btn-aksi btn-edit"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil preview-icon"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/></svg></a>

                                <form action="{{ route('obat.destroy', $obat->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data {{ $obat->nama_obat }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-aksi btn-delete"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash preview-icon"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada data obat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>