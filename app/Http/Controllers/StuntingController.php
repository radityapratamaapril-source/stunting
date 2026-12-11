<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class StuntingController extends Controller
{
    private function getRekapDataTotal(Request $request)
    {
        $tahun = $request->input('tahun', '2026');
        $bulanList = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        $rawRows = [
            ['no' => 1, 'tingkat' => 'KELURAHAN', 'jenis' => 'Kelurahan', 'nama' => 'ATANG SENJAYA', 'slug' => 'atang-senjaya', 'warna' => '#059669', 'data' => array_fill(0, 12, 0)],
            ['no' => 2, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'SEMPLAK BARAT', 'slug' => 'semplak-barat', 'warna' => '#0891b2', 'data' => array_fill(0, 12, 0)],
            ['no' => 3, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'PARAKAN JAYA', 'slug' => 'parakan-jaya', 'warna' => '#16a34a', 'data' => array_fill(0, 12, 0)],
            ['no' => 4, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'KEMANG', 'slug' => 'kemang', 'warna' => '#7c3aed', 'data' => array_fill(0, 12, 0)],
            ['no' => 5, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'JAMPANG', 'slug' => 'jampang', 'warna' => '#e11d48', 'data' => array_fill(0, 12, 0)],
            ['no' => 6, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'PONDOK UDIK', 'slug' => 'pondok-udik', 'warna' => '#2563eb', 'data' => array_fill(0, 12, 0)],
            ['no' => 7, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'BOJONG', 'slug' => 'bojong', 'warna' => '#d97706', 'data' => array_fill(0, 12, 0)],
            ['no' => 8, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'TEGAL', 'slug' => 'tegal', 'warna' => '#db2777', 'data' => array_fill(0, 12, 0)],
            ['no' => 9, 'tingkat' => 'DESA', 'jenis' => 'Desa', 'nama' => 'PABUARAN', 'slug' => 'pabuaran', 'warna' => '#4f46e5', 'data' => array_fill(0, 12, 0)],
        ];

        $mappingBulan = [
            0  => ['januari', 'jan'],
            1  => ['februari', 'feb'],
            2  => ['maret', 'mar'],
            3  => ['april', 'apr'],
            4  => ['mei'],
            5  => ['juni', 'jun'],
            6  => ['juli', 'jul'],
            7  => ['agustus', 'agu', 'aug'],
            8  => ['september', 'sep'],
            9  => ['oktober', 'okt', 'oct'],
            10 => ['november', 'nov'],
            11 => ['desember', 'des', 'dec']
        ];

        try {
            foreach ($rawRows as &$row) {
                $namaDesa = trim(strtoupper($row['nama']));
                
                foreach ($mappingBulan as $bIndex => $arrKeywords) {
                    $query = DB::table('stunting_anak')
                        ->whereYear('created_at', $tahun)
                        ->where(function($q) use ($arrKeywords) {
                            foreach ($arrKeywords as $kw) {
                                $q->orWhereRaw("LOWER(TRIM(bulan)) LIKE ?", ['%' . $kw . '%']);
                            }
                        })
                        ->where(function($q) use ($row, $namaDesa) {
                            $q->where('slug', $row['slug'])
                              ->orWhereRaw("UPPER(TRIM(desa_kel)) = ?", [$namaDesa]);
                            
                            if ($namaDesa === 'ATANG SENJAYA') {
                                $q->orWhereRaw("UPPER(TRIM(desa_kel)) LIKE ?", ['%ATS%'])
                                  ->orWhereRaw("UPPER(TRIM(desa_kel)) LIKE ?", ['%ATANG%']);
                            }
                        });

                    $count = $query->count();
                    $row['data'][$bIndex] = $count;
                }

                $savedData = DB::table('stunting_bulanan')
                    ->where('slug', $row['slug'])
                    ->where('tahun', $tahun)
                    ->get();

                foreach ($savedData as $item) {
                    if (isset($row['data'][$item->bulan_index])) {
                        $row['data'][$item->bulan_index] = (int) $item->jumlah;
                    }
                }
            }
        } catch (\Exception $e) {}

        return ['bulan' => $bulanList, 'rows' => $rawRows, 'tahun' => $tahun];
    }

    public function index(Request $request)
    {
        $rekap = $this->getRekapDataTotal($request);
        $datasets = [];
        foreach ($rekap['rows'] as $r) {
            $datasets[] = [
                'label' => $r['nama'],
                'slug' => $r['slug'],
                'data' => $r['data'],
                'borderColor' => $r['warna'],
                'backgroundColor' => $r['warna'],
                'tension' => 0.4,
                'borderWidth' => 2.5,
                'pointRadius' => 3,
            ];
        }

        return view('dashboard', [
            'rekap' => $rekap, 
            'datasets' => $datasets,
            'wilayahList' => $rekap['rows'],
            'tahunAktif' => $rekap['tahun']
        ]);
    }

    public function indexPenkes(Request $request)
    {
        $tahunAktif = $request->input('tahun', '2026');

        $daftarSummary = DB::table('posyandu_summary')->where('tahun', $tahunAktif)->get();
        $daftarDetail = DB::table('penkes_posyandu')->where('tahun', $tahunAktif)->get();

        $chartLabels = $daftarSummary->pluck('desa_kel')->toArray();
        $chartData = $daftarSummary->pluck('jumlah_posyandu')->toArray();

        return view('penkes', compact('daftarSummary', 'daftarDetail', 'chartLabels', 'chartData', 'tahunAktif'));
    }

    public function importPenkes(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $request->validate([
            'file_penkes' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
        ]);

        try {
            $file = $request->file('file_penkes');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $tahunTarget = $request->input('tahun', '2026');

            // --- 1. PROSES SHEET 'Summary' (Tabel Ringkasan) ---
            if ($spreadsheet->sheetNameExists('Summary')) {
                $sheetSummary = $spreadsheet->getSheetByName('Summary');
                $rowsSummary = $sheetSummary->toArray();
                
                for ($i = 5; $i < count($rowsSummary); $i++) {
                    $row = $rowsSummary[$i];
                    $desaKel = trim($row[1] ?? '');
                    if (empty($desaKel) || strtolower($desaKel) === 'nan') continue;

                    DB::table('posyandu_summary')->updateOrInsert(
                        ['desa_kel' => strtoupper($desaKel), 'tahun' => $tahunTarget],
                        [
                            'jumlah_posyandu' => is_numeric($row[2]) ? $row[2] : 0,
                            'jumlah_kader'    => is_numeric($row[3]) ? $row[3] : 0,
                            'memiliki_gedung' => is_numeric($row[4]) ? $row[4] : 0,
                            'pratama'         => is_numeric($row[5]) ? $row[5] : 0,
                            'madya'           => is_numeric($row[6]) ? $row[6] : 0,
                            'purnama'         => is_numeric($row[7]) ? $row[7] : 0,
                            'mandiri'         => is_numeric($row[8]) ? $row[8] : 0,
                            'updated_at'      => now(),
                        ]
                    );
                }
            }

            // --- 2. PROSES SHEET 'Sheet1' (Tabel Detail BNBA) ---
            if ($spreadsheet->sheetNameExists('Sheet1')) {
                $sheetDetail = $spreadsheet->getSheetByName('Sheet1');
                $rowsDetail = $sheetDetail->toArray();

                for ($i = 5; $i < count($rowsDetail); $i++) {
                    $row = $rowsDetail[$i];
                    $posyandu = trim($row[1] ?? '');
                    $desa = trim($row[2] ?? '');
                    if (empty($posyandu) || empty($desa)) continue;

                    DB::table('penkes_posyandu')->updateOrInsert(
                        ['nama_posyandu' => $posyandu, 'desa_kel' => strtoupper($desa), 'tahun' => $tahunTarget],
                        [
                            'alamat'       => $row[7] ?? '-',
                            'jam_buka'     => 'Kader: ' . ($row[9] ?? '-'),
                            'nama_petugas' => 'SK: ' . ($row[13] ?? '-'),
                            'tanggal'      => date('Y-m-d'),
                            'updated_at'   => now(),
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', 'File Excel Posyandu berhasil di-import/update untuk Tahun ' . $tahunTarget . '!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }
    }
    
   public function show(Request $request, $slug)
    {
        // Ambil tahun aktif dari request (default 2026)
        $tahunAktif = $request->input('tahun', 2026);
        // Ambil filter bulan dari request (jika ada)
        $bulanFilter = $request->input('bulan');

        $rekap = $this->getRekapDataTotal($request);
        $wilayahList = $rekap['rows'] ?? [];
        $wilayahAktif = collect($wilayahList)->firstWhere('slug', $slug);

        if (!$wilayahAktif) {
            abort(404);
        }

        $labelsBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $daftarPilihanBulan = $labelsBulan;
        $nilaiBulanan = $wilayahAktif['data'] ?? array_fill(0, 12, 0);

        $rekapTabel = [];
        for ($i = 0; $i < 12; $i++) {
            $rekapTabel[] = [
                'index' => $i,
                'bulan' => $labelsBulan[$i],
                'jumlah' => $nilaiBulanan[$i] ?? 0
            ];
        }

        // Query utama dengan filter wilayah, tahun, dan bulan yang spesifik
        $queryAnak = DB::table('stunting_anak')
            ->where('slug', $slug)
            ->whereYear('created_at', $tahunAktif); // Pastikan memfilter berdasarkan tahun aktif

        if (!empty($bulanFilter)) {
            // Filter ketat berdasarkan bulan yang dipilih
            $queryAnak->where('bulan', 'LIKE', '%' . $bulanFilter . '%');
        }

        $daftarAnak = $queryAnak->get();

        return view('wilayah', compact(
            'wilayahAktif', 
            'wilayahList', 
            'tahunAktif', 
            'bulanFilter', 
            'daftarAnak',
            'labelsBulan',
            'nilaiBulanan',
            'rekapTabel',
            'daftarPilihanBulan'
        ));
    }

    public function storeBulan(Request $request, $slug)
    {
        $request->validate([
            'bulan_index' => 'required|integer|between:0,11',
            'jumlah' => 'required|integer|min:0'
        ]);

        $tahun = $request->input('tahun', '2026');

        DB::table('stunting_bulanan')->updateOrInsert(
            ['slug' => $slug, 'bulan_index' => $request->bulan_index, 'tahun' => $tahun],
            ['jumlah' => $request->jumlah, 'updated_at' => now(), 'created_at' => now()]
        );

        return redirect()->back()->with('success', 'Data rekap bulanan berhasil disimpan!');
    }

    public function destroyBulan(Request $request, $slug, $bulanIndex)
    {
        $tahun = $request->input('tahun', '2026');
        
        DB::table('stunting_bulanan')
            ->where('slug', $slug)
            ->where('bulan_index', $bulanIndex)
            ->where('tahun', $tahun)
            ->delete();

        $labelsBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaBulan = $labelsBulan[$bulanIndex] ?? null;

        if ($namaBulan) {
            DB::table('stunting_anak')
                ->where('slug', $slug)
                ->where('bulan', 'LIKE', '%' . $namaBulan . '%')
                ->delete();
        }

        return redirect()->back()->with('success', 'Data rekap bulan berhasil dihapus!');
    }

   public function storeAnak(Request $request, $slug)
{
    $request->validate([
        'nik' => 'required|string|max:20',
        'nama' => 'required|string|max:100',
        'jk' => 'required|in:L,P',
        'nama_ortu' => 'required|string|max:100',
        'posyandu' => 'required|string|max:100',
        'usia' => 'required|string|max:50',
        'berat' => 'required|numeric',
        'tinggi' => 'required|numeric',
        'lingkar_lengan' => 'required|numeric',
        'status_gizi' => 'required|string|max:50',
        'bulan' => 'required|string',
    ]);

    // Ambil tahun aktif dari input form atau query string (default 2026)
    $tahunTarget = $request->input('tahun', '2026');
    $rekap = $this->getRekapDataTotal($request);
    $wilayahAktif = collect($rekap['rows'])->firstWhere('slug', $slug);

    DB::table('stunting_anak')->insert([
        'slug' => $slug,
        'bulan' => $request->bulan,
        'nik' => $request->nik,
        'nama' => strtoupper($request->nama),
        'jk' => $request->jk,
        'nama_ortu' => strtoupper($request->nama_ortu),
        'desa_kel' => $wilayahAktif['nama'] ?? 'KEMANG',
        'posyandu' => $request->posyandu,
        'usia' => $request->usia,
        'berat' => $request->berat,
        'tinggi' => $request->tinggi,
        'lingkar_lengan' => $request->lingkar_lengan,
        'status_gizi' => $request->status_gizi,
        // Buat tanggal sesuai dengan tahun target yang dipilih user agar masuk ke tahun tersebut
        'created_at' => $tahunTarget . '-01-01 00:00:00',
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Data anak berhasil ditambahkan untuk Tahun ' . $tahunTarget . '!');
}


    public function updateAnak(Request $request, $slug, $id)
    {
        $request->validate([
            'nik' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'jk' => 'required|in:L,P',
            'nama_ortu' => 'required|string|max:100',
            'posyandu' => 'required|string|max:100',
            'usia' => 'required|string|max:50',
            'berat' => 'required|numeric',
            'tinggi' => 'required|numeric',
            'lingkar_lengan' => 'required|numeric',
            'status_gizi' => 'required|string|max:50',
            'bulan' => 'required|string',
        ]);

        DB::table('stunting_anak')->where('id', $id)->where('slug', $slug)->update([
            'nik' => $request->nik,
            'nama' => strtoupper($request->nama),
            'jk' => $request->jk,
            'nama_ortu' => strtoupper($request->nama_ortu),
            'posyandu' => $request->posyandu,
            'usia' => $request->usia,
            'berat' => $request->berat,
            'tinggi' => $request->tinggi,
            'lingkar_lengan' => $request->lingkar_lengan,
            'status_gizi' => $request->status_gizi,
            'bulan' => $request->bulan,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data anak berhasil diperbarui!');
    }

    public function destroyAnak($slug, $id)
    {
        DB::table('stunting_anak')->where('id', $id)->where('slug', $slug)->delete();
        return redirect()->back()->with('success', 'Data anak berhasil dihapus dan rekap bulanan otomatis memperbarui!');
    }

    public function deleteAll(Request $request)
    {
        try {
            DB::table('stunting_anak')->delete();
            DB::table('stunting_bulanan')->delete();

            return redirect()->back()->with('success', 'Semua data stunting berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function deleteAllPenkes(Request $request)
    {
        $tahunTarget = $request->input('tahun', '2026');
        try {
            DB::table('posyandu_summary')->where('tahun', $tahunTarget)->delete();
            DB::table('penkes_posyandu')->where('tahun', $tahunTarget)->delete();

            return redirect()->back()->with('success', 'Semua data Posyandu dan Penkes berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function destroyPenkes($id)
    {
        try {
            DB::table('penkes_posyandu')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Data detail posyandu berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function downloadTemplateExcel($slug)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Data Anak');

        $headers = ['NIK', 'Nama', 'JK', 'Nama Ortu', 'Posyandu', 'Usia', 'Berat', 'Tinggi', 'Lingkar Lengan', 'Status Gizi', 'Bulan'];
        $sheet->fromArray($headers, null, 'A1');

        $contoh = ['3201123456789001', 'BUDI SANTOSO', 'L', 'SITI AMINAH', 'MELATI', '1 Tahun 4 Bulan', '9.5', '76.2', '12.5', 'Normal', 'Januari'];
        $sheet->fromArray($contoh, null, 'A2');

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Template_Stunting_' . strtoupper($slug) . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importFileMaster(Request $request)
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(900);

        $request->validate([
            'file_master' => 'required|file|mimes:xlsx,xls,csv,txt|max:30720',
        ]);

        try {
            $file = $request->file('file_master');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheetNames = $spreadsheet->getSheetNames();

            $bulanKeywords = [
                'Januari'   => ['janu', 'jan'],
                'Februari'  => ['febr', 'feb'],
                'Maret'     => ['mare', 'mar'],
                'April'     => ['apri', 'apr'],
                'Mei'       => ['mei', 'may'],
                'Juni'      => ['juni', 'jun'],
                'Juli'      => ['juli', 'jul'],
                'Agustus'   => ['agus', 'agu', 'aug', 'ags'],
                'September' => ['sept', 'sep'],
                'Oktober'   => ['okto', 'okt', 'oct'],
                'November'  => ['nove', 'nov'],
                'Desember'  => ['dese', 'des', 'dec']
            ];

            $totalProcessed = 0;

            $wilayahMap = [
                'atang-senjaya' => 'ATANG SENJAYA',
                'semplak-barat' => 'SEMPLAK BARAT',
                'parakan-jaya'  => 'PARAKAN JAYA',
                'kemang'        => 'KEMANG',
                'jampang'       => 'JAMPANG',
                'pondok-udik'   => 'PONDOK UDIK',
                'bojong'        => 'BOJONG',
                'tegal'         => 'TEGAL',
                'pabuaran'      => 'PABUARAN',
            ];

            foreach ($sheetNames as $sheetName) {
                $cleanSheetName = strtolower(trim($sheetName));
                $matchedBulan = null;

                foreach ($bulanKeywords as $namaBulanStandard => $keywords) {
                    foreach ($keywords as $kw) {
                        if (str_contains($cleanSheetName, $kw)) {
                            $matchedBulan = $namaBulanStandard;
                            break 2;
                        }
                    }
                }

                if (!$matchedBulan) {
                    continue;
                }

                $sheet = $spreadsheet->getSheetByName($sheetName);
                $rows = $sheet->toArray();

                if (count($rows) < 2) continue;

                $headerRowIndex = 0;
                $header = [];
                
                foreach ($rows as $rowIndex => $r) {
                    $rowStr = strtolower(implode(' ', array_map('strval', $r)));
                    if (str_contains($rowStr, 'nama') && (str_contains($rowStr, 'nik') || str_contains($rowStr, 'desa') || str_contains($rowStr, 'posyandu'))) {
                        $headerRowIndex = $rowIndex;
                        $header = array_map(function($h) {
                            return strtolower(trim(preg_replace('/[^a-zA-Z0-9_\s]/', '', (string)$h)));
                        }, $r);
                        break;
                    }
                }

                if (empty($header)) {
                    $headerRowIndex = 0;
                    $header = array_map(function($h) {
                        return strtolower(trim(preg_replace('/[^a-zA-Z0-9_\s]/', '', (string)$h)));
                    }, $rows[0]);
                }

                $findCol = function($possibilities) use ($header) {
                    foreach ($header as $index => $colName) {
                        foreach ($possibilities as $p) {
                            if ($colName === $p || str_contains($colName, $p)) {
                                return $index;
                            }
                        }
                    }
                    return false;
                };

                $idxNik    = $findCol(['nik']);
                $idxNama   = $findCol(['nama anak', 'nama_anak', 'nama']);
                $idxJk     = $findCol(['jk', 'l p', 'kelamin', 'jenis kelamin']);
                $idxOrtu   = $findCol(['nama orang tua', 'ortu', 'nama ortu', 'ibu', 'ayah']);
                $idxDesa   = $findCol(['desa kelurahan', 'desa_kel', 'desa', 'kelurahan']);
                $idxPos    = $findCol(['posyandu', 'nama posyandu']);
                $idxUsia   = $findCol(['usia', 'umur']);
                $idxBerat  = $findCol(['bb', 'berat', 'berat badan']);
                $idxTinggi = $findCol(['tb', 'tinggi', 'panjang', 'tinggi badan']);
                $idxLl     = $findCol(['lila', 'lingkar lengan', 'll']);
                $idxGizi   = array_search('status gizi', $header) !== false ? array_search('status gizi', $header) : $findCol(['gizi', 'status']);

                if ($idxNama === false) continue;

                for ($i = $headerRowIndex + 1; $i < count($rows); $i++) {
                    $row = $rows[$i];
                    $nama = trim((string)($row[$idxNama] ?? ''));
                    if (empty($nama) || strtolower($nama) === 'nama' || strtolower($nama) === 'no') continue;

                    $namaDesaRaw = ($idxDesa !== false && !empty($row[$idxDesa])) ? trim((string)$row[$idxDesa]) : 'KEMANG';
                    $slug = 'kemang';
                    $namaDesaClean = strtoupper($namaDesaRaw);

                    foreach ($wilayahMap as $s => $n) {
                        if (str_contains($namaDesaClean, $n) || ($n === 'ATANG SENJAYA' && (str_contains($namaDesaClean, 'ATS') || str_contains($namaDesaClean, 'ATANG')))) {
                            $slug = $s;
                            $namaDesaClean = $n;
                            break;
                        }
                    }

                    $nik = ($idxNik !== false && !empty($row[$idxNik])) ? preg_replace('/[^0-9]/', '', (string)$row[$idxNik]) : '-';
                    if (empty($nik)) $nik = '-';

                    $jkRaw = ($idxJk !== false) ? strtoupper(trim((string)$row[$idxJk])) : 'L';
                    $jk = (str_contains($jkRaw, 'P') && !str_contains($jkRaw, 'L')) ? 'P' : 'L';

                    // Update or Insert agar data ter-update otomatis jika file di-import ulang
                    DB::table('stunting_anak')->updateOrInsert(
                        [
                            'slug'  => $slug,
                            'nik'   => $nik,
                            'nama'  => strtoupper($nama),
                            'bulan' => $matchedBulan,
                        ],
                        [
                            'jk'             => $jk,
                            'nama_ortu'      => ($idxOrtu !== false && !empty($row[$idxOrtu])) ? strtoupper(trim((string)$row[$idxOrtu])) : '-',
                            'desa_kel'       => $namaDesaClean,
                            'posyandu'       => ($idxPos !== false && !empty($row[$idxPos])) ? trim((string)$row[$idxPos]) : '-',
                            'usia'           => ($idxUsia !== false && !empty($row[$idxUsia])) ? trim((string)$row[$idxUsia]) : '-',
                            'berat'          => ($idxBerat !== false && is_numeric($row[$idxBerat])) ? $row[$idxBerat] : 0,
                            'tinggi'         => ($idxTinggi !== false && is_numeric($row[$idxTinggi])) ? $row[$idxTinggi] : 0,
                            'lingkar_lengan' => ($idxLl !== false && is_numeric($row[$idxLl])) ? $row[$idxLl] : 0,
                            'status_gizi'    => ($idxGizi !== false && !empty($row[$idxGizi])) ? trim((string)$row[$idxGizi]) : 'Normal',
                            'updated_at'     => now(),
                            'created_at'     => now(), 
                        ]
                    );

                    $totalProcessed++;
                }
            }

            return redirect()->back()->with('success', "File Master berhasil di-import/update! Total {$totalProcessed} data anak berhasil disinkronkan.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }
    }  
}