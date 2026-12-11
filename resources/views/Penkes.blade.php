<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Posyandu - Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans flex flex-col min-h-screen">

    <div class="flex flex-1">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 text-white flex-shrink-0 flex flex-col p-5">
            <h1 class="text-lg font-bold text-emerald-400">STUNTING KEMANG</h1>
            <p class="text-xs text-slate-400 mt-1 mb-6">Pemantauan Real-Time</p>
            <nav class="space-y-1.5">
                <!-- Menu Dashboard Utama Stunting -->
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 text-sm rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white font-medium transition">
                    <span class="mr-2">🏠</span> Dashboard Stunting
                </a>
                <!-- Menu Data Posyandu (Aktif Saat Ini) -->
                <a href="{{ route('penkes') }}" class="flex items-center px-3 py-2.5 text-sm rounded-lg bg-emerald-600 text-white font-medium shadow">
                    <span class="mr-2">📊</span> Data Posyandu (Sheet 1 & 2)
                </a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto space-y-8">
            
            @if(session('success'))
                <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-300 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-500/20 border border-rose-500 text-rose-300 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold">Dashboard Rekapitulasi & Detail Posyandu (Tahun {{ $tahunAktif }})</h2>
                    <p class="text-sm text-slate-400">Sinkronisasi otomatis Sheet 1 (Summary Baru) dan Sheet 2 (Detail Lama BNBA).</p>
                </div>
                <div class="flex items-center flex-wrap gap-2">
                    <!-- Tombol Hapus Semua -->
                    <form action="{{ route('penkes.destroyAll') }}" method="POST" onsubmit="return confirm('PERHATIAN: Hapus seluruh data posyandu?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 cursor-pointer shadow">
                            <i class="fas fa-trash"></i> Hapus Semua
                        </button>
                    </form>

                    <!-- Tombol Tambah Data / Import Baru -->
                    <button onclick="toggleModal('modalTambah')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 cursor-pointer shadow">
                        <i class="fas fa-plus"></i> Tambah Data Excel
                    </button>

                    <!-- Tombol Update / Import Ulang Excel -->
                    <button onclick="toggleModal('modalUpdate')" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 cursor-pointer shadow">
                        <i class="fas fa-sync-alt"></i> Update Excel
                    </button>
                </div>
            </div>

            <!-- ================= BAGIAN 1: TABEL BARU (SUMMARY SHEET 1) & CHART ================= -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Tabel Rekap Sheet 1 -->
                <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 lg:col-span-1 space-y-4">
                    <h3 class="text-sm font-bold text-emerald-400 uppercase tracking-wide">
                        <i class="fas fa-table"></i> Tabel Ringkasan (Summary - Sheet 1)
                    </h3>
                    <div class="overflow-x-auto max-h-72">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-800 text-slate-300">
                                    <th class="py-2 px-2">Desa/Kel</th>
                                    <th class="py-2 px-2 text-right">Posyandu</th>
                                    <th class="py-2 px-2 text-right">Kader</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse($daftarSummary as $sum)
                                    <tr class="hover:bg-slate-800/50">
                                        <td class="py-2 px-2 font-medium">{{ $sum->desa_kel }}</td>
                                        <td class="py-2 px-2 text-right text-emerald-400 font-bold">{{ $sum->jumlah_posyandu }}</td>
                                        <td class="py-2 px-2 text-right">{{ $sum->jumlah_kader }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center py-4 text-slate-500">Belum ada data rekap. Silakan import file Excel.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Grafik Chart Sebaran Posyandu -->
                <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 lg:col-span-2 flex flex-col justify-between">
                    <h3 class="text-sm font-bold text-emerald-400 uppercase tracking-wide mb-2">
                        <i class="fas fa-chart-bar"></i> Grafik Sebaran Jumlah Posyandu per Wilayah
                    </h3>
                    <div class="relative h-60 w-full">
                        <canvas id="chartSummary"></canvas>
                    </div>
                </div>
            </div>

            <!-- ================= BAGIAN 2: TABEL LAMA (DETAIL BNBA SHEET 2) ================= -->
            <div class="bg-slate-900 p-6 rounded-xl border border-slate-800 space-y-4">
                <h3 class="text-sm font-bold text-sky-400 uppercase tracking-wide">
                    <i class="fas fa-list-alt"></i> Tabel Detail Lengkap (BNBA - Sheet 2)
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-800 text-slate-300 border-b border-slate-700">
                                <th class="py-3 px-3">No</th>
                                <th class="py-3 px-3">Desa / Kelurahan</th>
                                <th class="py-3 px-3">Nama Posyandu</th>
                                <th class="py-3 px-3">Alamat</th>
                                <th class="py-3 px-3">Kader</th>
                                <th class="py-3 px-3">No. SK</th>
                                <th class="py-3 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-slate-300">
                            @forelse($daftarDetail as $index => $item)
                                <tr class="hover:bg-slate-800/50">
                                    <td class="py-3 px-3">{{ $index + 1 }}</td>
                                    <td class="py-3 px-3 font-semibold text-emerald-400">{{ $item->desa_kel }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-100">{{ $item->nama_posyandu }}</td>
                                    <td class="py-3 px-3">{{ $item->alamat }}</td>
                                    <td class="py-3 px-3">{{ $item->jam_buka }}</td>
                                    <td class="py-3 px-3">{{ $item->nama_petugas }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <form action="{{ route('penkes.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-rose-400 hover:text-rose-300 font-medium cursor-pointer">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">Belum ada data detail posyandu. Silakan import file Excel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH DATA EXCEL -->
    <div id="modalTambah" class="fixed inset-0 bg-slate-950/80 hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 max-w-md w-full space-y-4 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-100"><i class="fas fa-plus text-emerald-500 mr-2"></i> Tambah Data Excel Baru</h3>
            <p class="text-xs text-slate-400">Pilih file Excel untuk menambahkan data baru ke dalam sistem.</p>
            <form action="{{ route('penkes.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="text-xs text-slate-400 mb-1 block">Pilih File Excel (.xlsx, .xls)</label>
                    <input type="file" name="file_penkes" required class="w-full bg-slate-800 border border-slate-700 rounded p-2 text-slate-100 file:bg-emerald-600 file:text-white file:border-0 file:rounded file:px-3 file:py-1">
                </div>
                <div>
                    <label class="text-xs text-slate-400 mb-1 block">Target Tahun Data</label>
                    <select name="tahun" class="w-full bg-slate-800 border border-slate-700 rounded p-2 text-slate-100">
                        <option value="2026" {{ ($tahunAktif ?? '2026') == '2026' ? 'selected' : '' }}>2026</option>
                        <option value="2025" {{ ($tahunAktif ?? '2026') == '2025' ? 'selected' : '' }}>2025</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-4 py-2 bg-slate-800 text-slate-300 rounded cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded cursor-pointer">Simpan Data Baru</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL UPDATE EXCEL -->
    <div id="modalUpdate" class="fixed inset-0 bg-slate-950/80 hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 max-w-md w-full space-y-4 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-100"><i class="fas fa-sync-alt text-blue-500 mr-2"></i> Update / Import Ulang Excel</h3>
            <p class="text-xs text-slate-400">Pilih file Excel terbaru untuk memperbarui data yang sudah ada di database.</p>
            <form action="{{ route('penkes.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="text-xs text-slate-400 mb-1 block">Pilih File Excel (.xlsx, .xls)</label>
                    <input type="file" name="file_penkes" required class="w-full bg-slate-800 border border-slate-700 rounded p-2 text-slate-100 file:bg-blue-600 file:text-white file:border-0 file:rounded file:px-3 file:py-1">
                </div>
                <div>
                    <label class="text-xs text-slate-400 mb-1 block">Target Tahun Data</label>
                    <select name="tahun" class="w-full bg-slate-800 border border-slate-700 rounded p-2 text-slate-100">
                        <option value="2026" {{ ($tahunAktif ?? '2026') == '2026' ? 'selected' : '' }}>2026</option>
                        <option value="2025" {{ ($tahunAktif ?? '2026') == '2025' ? 'selected' : '' }}>2025</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('modalUpdate')" class="px-4 py-2 bg-slate-800 text-slate-300 rounded cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded cursor-pointer">Proses Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT CHART & REAL-TIME AUTO-REFRESH -->
    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
            document.getElementById(id).classList.toggle('flex');
        }

        // Render Chart Summary
        const ctx = document.getElementById('chartSummary').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Posyandu',
                    data: @json($chartData),
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8', font: { size: 10 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { color: '#94a3b8' }, grid: { color: '#1e293b' } }
                }
            }
        });

        // Sistem Pemantauan Real-Time (Auto-refresh setiap 15 detik jika modal tertutup & tidak aktif mengetik)
        let userActive = false;
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => { userActive = true; });
            el.addEventListener('blur', () => { userActive = false; });
        });

        setInterval(() => {
            const isModalTambahOpen = document.getElementById('modalTambah').classList.contains('flex');
            const isModalUpdateOpen = document.getElementById('modalUpdate').classList.contains('flex');
            if (!isModalTambahOpen && !isModalUpdateOpen && !userActive) {
                window.location.reload();
            }
        }, 15000);
    </script>
</body>
</html>