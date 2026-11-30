<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
        

/* Container utama di bawah header Breeze */
.siswa-section {
    max-width: 1120px;
    margin: 2.5rem auto;
    padding: 0 1.25rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #18181b;
}

/* Bagian judul & tombol tambah */
.siswa-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.siswa-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #18181b;
}

.siswa-subtitle {
    margin: 0.3rem 0 0;
    font-size: 0.875rem;
    color: #71717a;
}

/* Kartu pembungkus tabel */
.table-card {
    background-color: #ffffff;
    border: 1px solid #e4e4e7;
    border-radius: 14px;
    overflow-x: auto;
    box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
}

.siswa-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 0.9rem;
}

.siswa-table thead {
    background-color: #fafafa;
    border-bottom: 1px solid #e4e4e7;
}

.siswa-table th {
    padding: 0.95rem 1.25rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #71717a;
    white-space: nowrap;
}

.siswa-table th:last-child {
    text-align: right;
}

.siswa-table tbody tr {
    border-bottom: 1px solid #f4f4f5;
    transition: background-color 0.15s ease;
}

.siswa-table tbody tr:last-child {
    border-bottom: none;
}

.siswa-table tbody tr:hover {
    background-color: #fafafa;
}

.siswa-table td {
    padding: 1rem 1.25rem;
    color: #3f3f46;
    vertical-align: middle;
    white-space: nowrap;
}

/* Detail teks & badge */
.cell-nama {
    font-weight: 600;
    color: #18181b !important;
}

.badge-kelas {
    display: inline-block;
    padding: 0.25rem 0.65rem;
    font-size: 0.78rem;
    font-weight: 600;
    color: #27272a;
    background-color: #f4f4f5;
    border: 1px solid #e4e4e7;
    border-radius: 999px;
}

.cell-mono {
    font-family: Consolas, Monaco, monospace;
    font-size: 0.85rem;
    color: #52525b;
}

/* Deretan tombol aksi */
.action-group {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 0.5rem;
}

.action-group form {
    margin: 0;
    display: inline-flex;
}

.btn-aksi {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.45rem 0.85rem;
    font-size: 0.8rem;
    font-weight: 600;
    line-height: 1;
    border-radius: 8px;
    border: 1px solid #e4e4e7;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
}

.btn-aksi:active {
    transform: scale(0.96);
}

/* Tombol Tambah Siswa */
.btn-tambah {
    background-color: #18181b;
    color: #ffffff;
    border-color: #18181b;
    padding: 0.65rem 1.1rem;
    font-size: 0.85rem;
}

.btn-tambah:hover {
    background-color: #27272a;
}


/* Tombol Edit */
.btn-edit {
    background-color: #ffffff;
    color: #3f3f46;
    
}

.btn-edit:hover {
    background-color: #f4f4f5;
    border-color: #d4d4d8;
}

/* Tombol Delete */
.btn-delete {
    background-color: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

.btn-delete:hover {
    background-color: #fee2e2;
    border-color: #fca5a5;
}

/* Jika data kosong */
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem !important;
    color: #a1a1aa;
}

@media (max-width: 640px) {
    .siswa-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* ================= FORM TAMBAH / EDIT ================= */
.form-section {
    max-width: 680px;
    margin: 2.5rem auto;
    padding: 0 1.25rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #18181b;
}

.form-header {
    margin-bottom: 1.5rem;
}

.form-card {
    background-color: #ffffff;
    border: 1px solid #e4e4e7;
    border-radius: 14px;
    padding: 1.75rem;
    box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
}

.siswa-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
}

.form-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #27272a;
}

.form-input,
.form-select {
    width: 100%;
    box-sizing: border-box;
    padding: 0.65rem 0.9rem;
    font-size: 0.9rem;
    font-family: inherit;
    color: #18181b;
    background-color: #ffffff;
    border: 1px solid #d4d4d8;
    border-radius: 8px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.form-input::placeholder {
    color: #a1a1aa;
}

.form-input:focus,
.form-select:focus {
    outline: none;
    border-color: #18181b;
    box-shadow: 0 0 0 3px rgba(24, 24, 27, 0.08);
}


.form-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-top: 0.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid #f4f4f5;
}

.btn-batal {
    background-color: #ffffff;
    color: #52525b;
    border-color: #d4d4d8;
    padding: 0.65rem 1.1rem;
    font-size: 0.85rem;
}

.btn-batal:hover {
    background-color: #f4f4f5;
    color: #18181b;
}

@media (max-width: 640px) {
    .form-row {
        grid-template-columns: 1fr;
    }

    .form-card {
        padding: 1.25rem;
    }
}

/* ================= DASHBOARD SUMMARY CARDS ================= */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
}

.stat-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.5rem;
    background-color: #ffffff;
    border: 1px solid #e4e4e7;
    border-radius: 14px;
    text-decoration: none;
    box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
    transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
}

.stat-card:hover {
    border-color: #a1a1aa;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -8px rgba(0, 0, 0, 0.08);
}

.stat-label {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #71717a;
}

.stat-value {
    margin: 0.65rem 0 1rem;
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1;
    letter-spacing: -0.03em;
    color: #18181b;
}

.stat-link {
    font-size: 0.82rem;
    font-weight: 600;
    color: #52525b;
}

.stat-card:hover .stat-link {
    color: #18181b;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

</style>

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
