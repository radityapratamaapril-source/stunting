<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportStuntingData extends Command
{
    protected $signature = 'stunting:import';
    protected $description = 'Import data stunting anak dari Excel master secara bersih dan anti-duplikat';

    public function handle()
    {
        ini_set('memory_limit', '512M');

        $filePath = base_path('MASTER STUNTING PKM KEC KEMANG 2026.xlsx');
        
        if (!file_exists($filePath)) {
            $this->error("File Excel tidak ditemukan di path: " . $filePath);
            return;
        }

        $this->info("Membaca file Excel...");
        $spreadsheet = IOFactory::load($filePath);
        
        // Bersihkan tabel terlebih dahulu agar data duplikat lama terhapus total
        DB::table('stunting_anak')->truncate();

        $totalInserted = 0;
        $globalSeen = []; // Array pelacak global untuk mencegah duplikasi lintas baris/sheet

        foreach ($spreadsheet->getSheetNames() as $sheetName) {
            $sheet = $spreadsheet->getSheetByName($sheetName);
            $rows = $sheet->toArray();
            if (count($rows) < 2) continue;

            $header = null;
            $header_row_idx = 0;
            for ($r = 0; $r < min(5, count($rows)); $r++) {
                $row_str = array_map('strval', $rows[$r]);
                if (in_array('NIK', $row_str) || in_array('Nama', $row_str)) {
                    $header = $rows[$r];
                    $header_row_idx = $r;
                    break;
                }
            }

            if (!$header) continue;

            $idxNik = array_search('NIK', $header);
            $idxNama = array_search('Nama', $header);
            $idxJk = array_search('JK', $header);
            $idxOrtu = array_search('Nama Ortu', $header);
            $idxDesa = array_search('Desa/Kel', $header);
            if ($idxDesa === false) {
                $idxDesa = array_search('DESA', $header);
            }
            $idxPos = array_search('Posyandu', $header);
            $idxUsia = array_search('Usia Saat Ukur', $header);
            $idxBerat = array_search('Berat', $header);
            $idxTinggi = array_search('Tinggi', $header);
            $idxGizi1 = array_search('BB/TB', $header);
            $idxGizi2 = array_search('TB/U', $header);

            if ($idxNama === false) continue;

            $sheetInserted = 0;
            for ($i = $header_row_idx + 1; $i < count($rows); $i++) {
                $row = $rows[$i];
                $nama = trim($row[$idxNama] ?? '');
                if (!$nama || strtolower($nama) === 'nama') continue;

                $nik = trim((string)($row[$idxNik] ?? '-'));
                // Bersihkan karakter aneh pada NIK jika ada
                $nik = preg_replace('/[^0-9]/', '', $nik);
                if (empty($nik)) {
                    $nik = '-';
                }

                $namaOrtu = trim((string)($row[$idxOrtu] ?? '-'));
                $desaKel = trim((string)($row[$idxDesa] ?? 'KEMANG'));
                if (!$desaKel) $desaKel = 'KEMANG';
                $slug = Str::slug($desaKel);
                $bulan = trim($sheetName);

                // Buat Kunci Unik yang sangat ketat (Bulan + NIK valid ATAU Bulan + Nama Anak + Nama Ortu)
                if ($nik !== '-') {
                    $uniqueKey = strtolower($bulan . '-' . $nik);
                } else {
                    $uniqueKey = strtolower($bulan . '-' . $nama . '-' . $namaOrtu);
                }

                // Jika kunci ini sudah pernah dimasukkan, lewati (Cegah Duplikat)
                if (isset($globalSeen[$uniqueKey])) {
                    continue;
                }
                $globalSeen[$uniqueKey] = true;

                $statusGizi = trim($row[$idxGizi1] ?? ($row[$idxGizi2] ?? 'Normal'));
                if (empty($statusGizi) || $statusGizi == '-') {
                    $statusGizi = 'Normal';
                }

                DB::table('stunting_anak')->insert([
                    'slug' => $slug,
                    'bulan' => $bulan,
                    'nik' => $nik !== '-' ? $nik : '-',
                    'nama' => $nama,
                    'jk' => $row[$idxJk] ?? 'L',
                    'nama_ortu' => $namaOrtu,
                    'desa_kel' => $desaKel,
                    'posyandu' => $row[$idxPos] ?? '-',
                    'usia' => $row[$idxUsia] ?? '-',
                    'berat' => is_numeric($row[$idxBerat] ?? null) ? $row[$idxBerat] : 0,
                    'tinggi' => is_numeric($row[$idxTinggi] ?? null) ? $row[$idxTinggi] : 0,
                    'status_gizi' => $statusGizi,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $sheetInserted++;
                $totalInserted++;
            }
            $this->info("Sheet '{$sheetName}' berhasil diimpor: {$sheetInserted} data unik.");
        }

        $this->info("SELESAI! Total keseluruhan {$totalInserted} data bersih tanpa duplikat.");
    }
}