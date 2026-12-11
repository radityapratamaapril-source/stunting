<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Web Monitoring Stunting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans flex flex-col min-h-screen">

    <div class="flex flex-1">
        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 text-white flex-shrink-0 flex flex-col">
            <div class="p-5 border-b border-slate-800">
                <h1 class="text-lg font-bold tracking-wide text-emerald-400">STUNTING KEMANG</h1>
                <p class="text-xs text-slate-400 mt-1">Pemantauan Gizi Wilayah</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard', ['tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition bg-emerald-600 text-white">
                    <span class="mr-2 text-base">🏠</span> Data Total (Dashboard)
                </a>
                <a href="{{ route('penkes', ['tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span class="mr-2 text-base">📢</span> Penkes
                </a>

                <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Daftar Desa (8)</div>
                @foreach($wilayahList as $w)
                    @if($w['jenis'] === 'Desa')
                        <a href="{{ route('wilayah.show', ['slug' => $w['slug'], 'tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                            <span class="w-2.5 h-2.5 rounded-full mr-2.5" style="background-color: {{ $w['warna'] }}"></span>
                            {{ $w['nama'] }}
                        </a>
                    @endif
                @endforeach

                <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Kelurahan (1)</div>
                @foreach($wilayahList as $w)
                    @if($w['jenis'] === 'Kelurahan')
                        <a href="{{ route('wilayah.show', ['slug' => $w['slug'], 'tahun' => $tahunAktif]) }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                            <span class="w-2.5 h-2.5 rounded-full mr-2.5" style="background-color: {{ $w['warna'] }}"></span>
                            {{ $w['nama'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </aside>

        <!-- KONTEN UTAMA KANAN -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-950 space-y-8">
            <div class="max-w-7xl mx-auto space-y-6">

                @if(session('success'))
                    <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-100">Rekapitulasi Data Stunting Kecamatan Kemang Tahun {{ $tahunAktif }}</h2>
                        <p class="text-sm text-slate-400">Grafik tren keseluruhan dan tabel rekap data total per wilayah.</p>
                    </div>

                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <label class="text-xs text-slate-400 font-semibold">Tahun:</label>
                        <select name="tahun" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 text-sm rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500 cursor-pointer">
                            @for($y = 2026; $y <= 2050; $y++)
                                <option value="{{ $y }}" {{ $tahunAktif == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                </div>

                <!-- GRAFIK UTAMA -->
                <div class="bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-800 space-y-4">
                    <div class="flex flex-col space-y-3">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Filter Tampilan Grafik:</span>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="filterWilayah('all', this)" class="filter-btn bg-slate-100 text-slate-900 border border-slate-600 text-xs font-semibold px-3 py-1.5 rounded-full transition cursor-pointer">
                                Tampilkan Semua
                            </button>
                            @foreach($rekap['rows'] as $index => $w)
                                <button onclick="filterWilayah({{ $index }}, this)" class="filter-btn bg-slate-800 text-slate-300 border border-slate-700 text-xs font-medium px-3 py-1.5 rounded-full transition cursor-pointer flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $w['warna'] }}"></span>
                                    {{ $w['nama'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative h-[380px] w-full pt-2">
                        <canvas id="stuntingChart"></canvas>
                    </div>
                </div>

                <!-- TABEL REKAPITULASI TOTAL -->
                <div class="bg-slate-900 rounded-xl shadow-sm border border-slate-800 overflow-hidden">
                    <div class="flex flex-col md:flex-row justify-between items-center p-6 border-b border-slate-800 gap-4">
                        <h3 class="text-base font-bold text-slate-100">Tabel Rekap Total Kasus Stunting Per Bulan</h3>
                        
                        <div class="flex items-center gap-2">
                            <!-- Tombol Delete All Data -->
                            <form action="{{ route('stunting.delete.all') }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus SEMUA data stunting dari seluruh wilayah? Data Penkes tidak akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2 rounded transition flex items-center gap-1.5 shadow">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Delete All Data
                                </button>
                            </form>

                            <!-- Tombol Import File Master -->
                            <form action="{{ route('stunting.import.master') }}" method="POST" enctype="multipart/form-data" class="flex items-center">
                                @csrf
                                <input type="file" name="file_master" id="fileMasterInput" class="hidden" accept=".xlsx, .xls, .csv" onchange="this.form.submit()">
                                <button type="button" onclick="document.getElementById('fileMasterInput').click()" 
                                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded transition flex items-center gap-1.5 shadow">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    Import File Master
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="overflow-x-auto p-6">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-800 text-slate-300 border-b border-slate-700">
                                    <th class="py-3 px-3 text-center">NO</th>
                                    <th class="py-3 px-3">TINGKAT</th>
                                    <th class="py-3 px-3">DESA / KELURAHAN</th>
                                    @foreach($rekap['bulan'] as $b)
                                        <th class="py-3 px-2 text-center uppercase">{{ $b }}</th>
                                    @endforeach
                                    <th class="py-3 px-3 text-center">SELISIH BULAN TERAKHIR</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-slate-300">
                                @php 
                                    $totalPerBulan = array_fill(0, 12, 0); 
                                @endphp
                                @foreach($rekap['rows'] as $row)
                                    @php
                                        $dataBulan = $row['data'];
                                        $selisih = ($dataBulan[9] ?? 0) - ($dataBulan[8] ?? 0); 
                                        for($i=0; $i<12; $i++) {
                                            $totalPerBulan[$i] += ($dataBulan[$i] ?? 0);
                                        }
                                    @endphp
                                    <tr class="hover:bg-slate-800/50">
                                        <td class="py-3 px-3 text-center">{{ $row['no'] }}</td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-1 text-[10px] font-semibold rounded {{ $row['tingkat'] === 'KELURAHAN' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                                                {{ $row['tingkat'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 font-semibold text-slate-100">
                                            <a href="{{ route('wilayah.show', ['slug' => $row['slug'], 'tahun' => $tahunAktif]) }}" class="hover:text-emerald-400 transition">
                                                {{ $row['nama'] }}
                                            </a>
                                        </td>
                                        @foreach($dataBulan as $val)
                                            <td class="py-3 px-2 text-center {{ $val > 0 ? 'text-slate-200 font-semibold' : 'text-slate-600' }}">
                                                {{ $val > 0 ? $val : '0' }}
                                            </td>
                                        @endforeach
                                        <td class="py-3 px-3 text-center font-bold {{ $selisih > 0 ? 'text-red-400' : ($selisih < 0 ? 'text-emerald-400' : 'text-slate-400') }}">
                                            {{ $selisih > 0 ? '+' . $selisih : $selisih }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-800 font-bold text-slate-100 border-t-2 border-slate-700">
                                    <td colspan="3" class="py-3 px-3 text-right uppercase">TOTAL</td>
                                    @foreach($totalPerBulan as $tot)
                                        <td class="py-3 px-2 text-center">{{ $tot }}</td>
                                    @endforeach
                                    <td class="py-3 px-3 text-center">-</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        const labelsBulan = @json($rekap['bulan']);
        const datasetsWilayah = @json($datasets);

        const ctx = document.getElementById('stuntingChart').getContext('2d');
        const stuntingChart = new Chart(ctx, {
            type: 'line',
            data: { labels: labelsBulan, datasets: datasetsWilayah },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        borderColor: '#334155',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#1e293b' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                },
                elements: {
                    line: { tension: 0.4, borderWidth: 2.5 },
                    point: { radius: 3, hoverRadius: 6 }
                },
                spanGaps: true
            }
        });

        function filterWilayah(selectedIndex, btnElement) {
            stuntingChart.data.datasets.forEach((dataset, index) => {
                if (selectedIndex === 'all') {
                    dataset.hidden = false;
                } else {
                    dataset.hidden = (index !== selectedIndex);
                }
            });
            stuntingChart.update();

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-slate-100', 'text-slate-900', 'border-slate-600', 'font-semibold');
                btn.classList.add('bg-slate-800', 'text-slate-300', 'border-slate-700', 'font-medium');
            });

            btnElement.classList.remove('bg-slate-800', 'text-slate-300', 'border-slate-700', 'font-medium');
            btnElement.classList.add('bg-slate-100', 'text-slate-900', 'border-slate-600', 'font-semibold');
        }
    </script>
</body>
</html>