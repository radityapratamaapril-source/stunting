<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap {{ $wilayahAktif['nama'] }} ({{ $tahunAktif }}) - Web Monitoring Stunting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body.pdf-export-mode .no-pdf {
            display: none !important;
        }

        body[data-printing-menu="dashboard"] .menu-export-area:not([data-export-menu="dashboard"]),
        body[data-printing-menu="penkes"] .menu-export-area:not([data-export-menu="penkes"]),
        body[data-printing-menu="wilayah"] .menu-export-area:not([data-export-menu="wilayah"]) {
            display: none !important;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            .no-pdf,
            aside,
            button[type="submit"],
            form[action*="import"],
            form[action*="destroy"] {
                display: none !important;
            }

            body[data-printing-menu="dashboard"] .menu-export-area:not([data-export-menu="dashboard"]),
            body[data-printing-menu="penkes"] .menu-export-area:not([data-export-menu="penkes"]),
            body[data-printing-menu="wilayah"] .menu-export-area:not([data-export-menu="wilayah"]) {
                display: none !important;
            }

            html,
            body {
                width: 100%;
                overflow: visible !important;
                background-color: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            main {
                padding: 0 !important;
                background-color: #ffffff !important;
                overflow: visible !important;
            }

            .pdf-card {
                background-color: #ffffff !important;
                color: #0f172a !important;
                border-color: #cbd5e1 !important;
                box-shadow: none !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pdf-text-light {
                color: #0f172a !important;
            }

            .pdf-text-muted {
                color: #475569 !important;
            }

            .pdf-table-head {
                background-color: #f1f5f9 !important;
                color: #0f172a !important;
                border-color: #cbd5e1 !important;
            }

            .pdf-table-body {
                color: #0f172a !important;
            }

            .pdf-table-body tr {
                border-color: #e2e8f0 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            table {
                width: 100% !important;
                table-layout: auto !important;
                border-collapse: collapse !important;
            }

            thead {
                display: table-header-group;
            }

            th,
            td {
                white-space: nowrap !important;
                font-size: 10px !important;
            }

            .overflow-x-auto,
            .overflow-y-auto,
            .max-h-\[300px\] {
                max-height: none !important;
                overflow: visible !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans flex flex-col min-h-screen">

    <div class="flex flex-1">
        <!-- SIDEBAR KIRI -->
        <aside class="no-pdf w-64 bg-slate-900 border-r border-slate-800 text-white flex-shrink-0 flex flex-col">
            <div class="p-5 border-b border-slate-800">
                <h1 class="text-lg font-bold tracking-wide text-emerald-400">STUNTING KEMANG</h1>
                <p class="text-xs text-slate-400 mt-1">Pemantauan Gizi Wilayah</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard', ['tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span class="mr-2 text-base">🏠</span> Data Total (Dashboard)
                </a>
                <a href="{{ route('penkes', ['tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span class="mr-2 text-base">📢</span> Penkes
                </a>

                <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Daftar Desa (8)</div>
                @foreach($wilayahList as $w)
                    @if($w['jenis'] === 'Desa')
                        <a href="{{ route('wilayah.show', ['slug' => $w['slug'], 'tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ $wilayahAktif['slug'] === $w['slug'] ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-2.5 h-2.5 rounded-full mr-2.5" style="background-color: {{ $w['warna'] }}"></span>
                            {{ $w['nama'] }}
                        </a>
                    @endif
                @endforeach

                <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Kelurahan (1)</div>
                @foreach($wilayahList as $w)
                    @if($w['jenis'] === 'Kelurahan')
                        <a href="{{ route('wilayah.show', ['slug' => $w['slug'], 'tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ $wilayahAktif['slug'] === $w['slug'] ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-2.5 h-2.5 rounded-full mr-2.5" style="background-color: {{ $w['warna'] }}"></span>
                            {{ $w['nama'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </aside>

        <!-- KONTEN UTAMA KANAN (KHUSUS MENU WILAYAH) -->
        <main class="menu-export-area flex-1 p-6 md:p-8 overflow-y-auto bg-slate-950 space-y-8" data-export-menu="wilayah">
            <div class="max-w-7xl mx-auto space-y-6">

                @if(session('success'))
                    <div class="no-pdf bg-emerald-500/20 border border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="no-pdf bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- HEADER & FILTER -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded bg-blue-500/20 text-blue-400 border border-blue-500/30">
                            {{ $wilayahAktif['tingkat'] }}
                        </span>
                        <h2 class="pdf-text-light text-2xl font-bold text-slate-100 mt-1">
                            Rekap Data {{ $wilayahAktif['nama'] }} (Tahun {{ $tahunAktif }})
                        </h2>
                        <p class="pdf-text-muted text-sm text-slate-400">
                            Grafik perkembangan bulanan dan database detail anak stunting wilayah ini.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <form method="GET" action="{{ route('wilayah.show', $wilayahAktif['slug']) }}" class="no-pdf flex items-center gap-2">
                            <label class="text-xs text-slate-400 font-semibold">Tahun:</label>
                            <select name="tahun" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 text-sm rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500 cursor-pointer">
                                @for($y = 2026; $y <= 2050; $y++)
                                    <option value="{{ $y }}" {{ $tahunAktif == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </form>

                        <button type="button" onclick="exportMenuPDF('wilayah')" class="no-pdf bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition flex items-center gap-1.5 shadow cursor-pointer">
                            📄 Ekspor PDF
                        </button>

                        <a href="{{ route('dashboard', ['tahun' => $tahunAktif]) }}" class="no-pdf text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-2 rounded-lg border border-slate-700 transition">
                            ← Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <!-- GRAFIK & TABEL BULANAN -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Grafik Wilayah -->
                    <div class="pdf-card lg:col-span-2 bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-800 flex flex-col justify-between">
                        <h3 class="pdf-text-light text-base font-bold text-slate-100 mb-4">
                            Grafik Tren Kasus ({{ $wilayahAktif['nama'] }})
                        </h3>
                        <div class="relative h-[300px] w-full">
                            <canvas id="wilayahChart"></canvas>
                        </div>
                    </div>

                    <!-- Tabel Rekap Per Bulan -->
                    <div class="pdf-card bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-800 flex flex-col space-y-4">
                        <h3 class="pdf-text-light text-base font-bold text-slate-100">Rekap Kasus Bulanan</h3>
                        <div class="overflow-y-auto max-h-[300px]">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="pdf-table-head bg-slate-800 text-slate-300 border-b border-slate-700">
                                        <th class="p-2.5">Bulan</th>
                                        <th class="p-2.5 text-center">Kasus</th>
                                        <th class="p-2.5 text-center no-pdf">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="pdf-table-body divide-y divide-slate-800 text-slate-300">
                                    @foreach($rekapTabel as $rt)
                                        <tr class="hover:bg-slate-800/50">
                                            <td class="p-2.5 font-medium">{{ $rt['bulan'] }}</td>
                                            <td class="p-2.5 text-center font-semibold {{ $rt['jumlah'] > 0 ? 'text-emerald-400' : 'text-slate-500' }}">
                                                {{ $rt['jumlah'] > 0 ? $rt['jumlah'] . ' anak' : '-' }}
                                            </td>
                                            <td class="p-2.5 text-center no-pdf">
                                                @if($rt['jumlah'] > 0)
                                                    <form action="{{ route('stunting.destroy.bulan', ['slug' => $wilayahAktif['slug'], 'bulanIndex' => $rt['index']]) }}" method="POST" onsubmit="return confirm('Hapus rekap dan data anak bulan {{ $rt['bulan'] }}?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                                                        <button type="submit" class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-2 py-1 rounded text-[11px] transition border border-red-500/30">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-slate-600">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- DATABASE DETAIL ANAK STUNTING -->
                <div class="pdf-card bg-slate-900 rounded-xl shadow-sm border border-slate-800 overflow-hidden space-y-4">
                    <div class="p-6 border-b border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="pdf-text-light text-base font-bold text-slate-100">
                                Database Detail Anak Stunting ({{ $wilayahAktif['nama'] }})
                            </h3>
                            <p class="pdf-text-muted text-xs text-slate-400 mt-0.5">
                                Data by-name NIK, Posyandu, Usia, Lingkar Lengan (LL), dan Status Gizi.
                            </p>
                        </div>

                        <div class="no-pdf flex flex-wrap items-center gap-2">
                            <form method="GET" action="{{ route('wilayah.show', $wilayahAktif['slug']) }}" class="flex items-center">
                                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                                <select name="bulan" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 text-xs rounded-lg px-3 py-2 cursor-pointer">
                                    <option value="">-- Semua Bulan --</option>
                                    @foreach($daftarPilihanBulan as $b)
                                        <option value="{{ $b }}" {{ isset($bulanFilter) && $bulanFilter == $b ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </form>

                            <a href="{{ route('stunting.template', $wilayahAktif['slug']) }}" class="bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold px-3 py-2 rounded-lg border border-slate-700 transition flex items-center gap-1.5">
                                📥 Template Excel
                            </a>

                            <form action="{{ route('stunting.import.anak', $wilayahAktif['slug']) }}" method="POST" enctype="multipart/form-data" class="inline">
                                @csrf
                                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                                <input type="file" name="file_import" id="fileImport{{ $wilayahAktif['slug'] }}" class="hidden" accept=".xlsx, .xls, .csv" onchange="this.form.submit()">
                                <button type="button" onclick="document.getElementById('fileImport{{ $wilayahAktif['slug'] }}').click()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center gap-1.5 shadow">
                                    📊 Import Excel
                                </button>
                            </form>
                            <form action="{{ route('stunting.import.master') }}" method="POST" enctype="multipart/form-data" class="inline">
    @csrf
    <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
    <input type="hidden" name="reupload" value="1">
    <input type="file" name="file_master" id="reuploadMasterInput" class="hidden" accept=".xlsx, .xls, .csv" onchange="this.form.submit()">
    <button type="button" onclick="document.getElementById('reuploadMasterInput').click()"
            class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-4 py-2 rounded transition flex items-center gap-1.5 shadow cursor-pointer">
        🔄 Upload Ulang Excel
    </button>
</form>

                            <button onclick="document.getElementById('modalTambahAnak').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center gap-1.5 shadow">
                                + Tambah Data Anak
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto px-6 pb-6">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="pdf-table-head bg-slate-800 text-slate-300 border-b border-slate-700">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">NIK</th>
                                    <th class="py-3 px-3">Nama Anak</th>
                                    <th class="py-3 px-3 text-center">JK</th>
                                    <th class="py-3 px-3">Nama Ortu</th>
                                    <th class="py-3 px-3">Posyandu</th>
                                    <th class="py-3 px-3">Usia</th>
                                    <th class="py-3 px-3 text-center">BB (kg)</th>
                                    <th class="py-3 px-3 text-center">TB (cm)</th>
                                    <th class="py-3 px-3 text-center">LL (cm)</th>
                                    <th class="py-3 px-3">Status Gizi</th>
                                    <th class="py-3 px-3 text-center">Bulan</th>
                                    <th class="py-3 px-3 text-center no-pdf">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="pdf-table-body divide-y divide-slate-800 text-slate-300">
                                @forelse($daftarAnak as $index => $anak)
                                    <tr class="hover:bg-slate-800/50">
                                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                                        <td class="py-3 px-3 font-mono text-slate-400">{{ $anak->nik }}</td>
                                        <td class="py-3 px-3 font-semibold text-slate-100">{{ $anak->nama }}</td>
                                        <td class="py-3 px-3 text-center">{{ $anak->jk }}</td>
                                        <td class="py-3 px-3">{{ $anak->nama_ortu }}</td>
                                        <td class="py-3 px-3">{{ $anak->posyandu }}</td>
                                        <td class="py-3 px-3">{{ $anak->usia }}</td>
                                        <td class="py-3 px-3 text-center">{{ $anak->berat }}</td>
                                        <td class="py-3 px-3 text-center">{{ $anak->tinggi }}</td>
                                        <td class="py-3 px-3 text-center font-semibold text-emerald-400">{{ $anak->lingkar_lengan ?? '-' }}</td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                {{ $anak->status_gizi }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-center">{{ $anak->bulan }}</td>
                                        <td class="py-3 px-3 text-center flex items-center justify-center gap-1.5 no-pdf">
                                            <button onclick="bukaModalEdit({id: {{ $anak->id }}, nik: '{{ $anak->nik }}', nama: '{{ $anak->nama }}', jk: '{{ $anak->jk }}', nama_ortu: '{{ $anak->nama_ortu }}', posyandu: '{{ $anak->posyandu }}', usia: '{{ $anak->usia }}', berat: '{{ $anak->berat }}', tinggi: '{{ $anak->tinggi }}', lingkar_lengan: '{{ $anak->lingkar_lengan }}', status_gizi: '{{ $anak->status_gizi }}', bulan: '{{ $anak->bulan }}'})"
                                                    class="bg-amber-500/20 hover:bg-amber-500/30 text-amber-400 px-2 py-1 rounded text-[11px] transition border border-amber-500/30">
                                                Edit
                                            </button>

                                            <form action="{{ route('stunting.destroy.anak', ['slug' => $wilayahAktif['slug'], 'id' => $anak->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data anak ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                                                <button type="submit" class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-2 py-1 rounded text-[11px] transition border border-red-500/30">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center py-8 text-slate-500">
                                            Belum ada data anak untuk wilayah ini pada tahun {{ $tahunAktif }}. Silakan Import File Master atau tambah data manual.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH DATA ANAK -->
    <div id="modalTambahAnak" class="no-pdf hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 overflow-y-auto">
        <div class="bg-slate-900 border border-slate-800 rounded-xl max-w-lg w-full p-6 space-y-4 shadow-2xl my-8">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Tambah Data Anak Stunting (Tahun {{ $tahunAktif }})</h3>
                <button onclick="document.getElementById('modalTambahAnak').classList.add('hidden')" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <form action="{{ route('stunting.store.anak', $wilayahAktif['slug']) }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">NIK</label>
                        <input type="text" name="nik" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Nama Anak</label>
                        <input type="text" name="nama" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jenis Kelamin</label>
                        <select name="jk" class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                            <option value="L">Laki-laki (L)</option>
                            <option value="P">Perempuan (P)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Posyandu</label>
                        <input type="text" name="posyandu" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Usia (Contoh: 1 Tahun 2 Bulan)</label>
                        <input type="text" name="usia" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Berat (kg)</label>
                        <input type="number" step="0.1" name="berat" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Tinggi (cm)</label>
                        <input type="number" step="0.1" name="tinggi" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Lingkar Lengan (LL)</label>
                        <input type="number" step="0.1" name="lingkar_lengan" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Status Gizi</label>
                        <input type="text" name="status_gizi" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white" placeholder="Contoh: Pendek / Normal">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Bulan Laporan</label>
                        <select name="bulan" class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                            @foreach($labelsBulan as $lb)
                                <option value="{{ $lb }}">{{ $lb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambahAnak').classList.add('hidden')" class="bg-slate-800 text-slate-300 px-4 py-2 rounded text-xs font-semibold">Batal</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded text-xs font-semibold shadow">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA ANAK -->
    <div id="modalEditAnak" class="no-pdf hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 overflow-y-auto">
        <div class="bg-slate-900 border border-slate-800 rounded-xl max-w-lg w-full p-6 space-y-4 shadow-2xl my-8">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Edit Data Anak Stunting</h3>
                <button onclick="document.getElementById('modalEditAnak').classList.add('hidden')" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <form id="formEditAnak" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">NIK</label>
                        <input type="text" name="nik" id="edit_nik" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Nama Anak</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jenis Kelamin</label>
                        <select name="jk" id="edit_jk" class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                            <option value="L">Laki-laki (L)</option>
                            <option value="P">Perempuan (P)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" id="edit_nama_ortu" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Posyandu</label>
                        <input type="text" name="posyandu" id="edit_posyandu" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Usia</label>
                        <input type="text" name="usia" id="edit_usia" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Berat (kg)</label>
                        <input type="number" step="0.1" name="berat" id="edit_berat" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Tinggi (cm)</label>
                        <input type="number" step="0.1" name="tinggi" id="edit_tinggi" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Lingkar Lengan (LL)</label>
                        <input type="number" step="0.1" name="lingkar_lengan" id="edit_lingkar_lengan" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Status Gizi</label>
                        <input type="text" name="status_gizi" id="edit_status_gizi" required class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Bulan Laporan</label>
                        <select name="bulan" id="edit_bulan" class="w-full bg-slate-800 border border-slate-700 rounded px-3 py-2 text-xs text-white">
                            @foreach($labelsBulan as $lb)
                                <option value="{{ $lb }}">{{ $lb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEditAnak').classList.add('hidden')" class="bg-slate-800 text-slate-300 px-4 py-2 rounded text-xs font-semibold">Batal</button>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded text-xs font-semibold shadow">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const labelsBulan = @json($labelsBulan);
        const nilaiBulanan = @json($nilaiBulanan);

        const ctx = document.getElementById('wilayahChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelsBulan,
                datasets: [{
                    label: 'Kasus Stunting',
                    data: nilaiBulanan,
                    borderColor: '{{ $wilayahAktif["warna"] }}',
                    backgroundColor: '{{ $wilayahAktif["warna"] }}',
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#1e293b' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                }
            }
        });

        function exportMenuPDF(menuName) {
            document.body.classList.add('pdf-export-mode');
            document.body.setAttribute('data-printing-menu', menuName);
            const restore = () => {
                document.body.classList.remove('pdf-export-mode');
                document.body.removeAttribute('data-printing-menu');
                window.removeEventListener('afterprint', restore);
            };
            window.addEventListener('afterprint', restore);
            window.print();
            setTimeout(restore, 1200);
        }

        function bukaModalEdit(data) {
            const form = document.getElementById('formEditAnak');
            form.action = `/wilayah/{{ $wilayahAktif['slug'] }}/anak/${data.id}`;

            document.getElementById('edit_nik').value = data.nik;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_jk').value = data.jk;
            document.getElementById('edit_nama_ortu').value = data.nama_ortu;
            document.getElementById('edit_posyandu').value = data.posyandu;
            document.getElementById('edit_usia').value = data.usia;
            document.getElementById('edit_berat').value = data.berat;
            document.getElementById('edit_tinggi').value = data.tinggi;
            document.getElementById('edit_lingkar_lengan').value = data.lingkar_lengan;
            document.getElementById('edit_status_gizi').value = data.status_gizi;
            document.getElementById('edit_bulan').value = data.bulan;

            document.getElementById('modalEditAnak').classList.remove('hidden');
        }
    </script>
</body>
</html>