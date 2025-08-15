<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Video;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ExcelController extends Controller
{
    public function showImport()
    {
        return view('admin.excel.import');
    }
    /**
     * Export template Excel untuk import data
     */
    public function exportTemplate()
    {
        $spreadsheet = new Spreadsheet();
        
        // Sheet 1: Template Dokter
        $doctorSheet = $spreadsheet->getActiveSheet();
        $doctorSheet->setTitle('Template Dokter');
        
        // Header untuk dokter
        $doctorHeaders = [
            'A1' => 'Nama Dokter',
            'B1' => 'Spesialisasi',
            'C1' => 'Poli',
            'D1' => 'Status Aktif (1=Aktif, 0=Tidak)',
            'E1' => 'Keterangan'
        ];
        
        foreach ($doctorHeaders as $cell => $header) {
            $doctorSheet->setCellValue($cell, $header);
        }
        
        // Style header dokter
        $doctorSheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);
        
        // Contoh data dokter
        $doctorSheet->setCellValue('A2', 'Dr. John Doe');
        $doctorSheet->setCellValue('B2', 'Dokter Umum');
        $doctorSheet->setCellValue('C2', 'Umum');
        $doctorSheet->setCellValue('D2', '1');
        $doctorSheet->setCellValue('E2', 'Contoh data - hapus baris ini');
        
        // Auto width untuk kolom dokter
        foreach (range('A', 'E') as $col) {
            $doctorSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Sheet 2: Template Jadwal
        $scheduleSheet = $spreadsheet->createSheet();
        $scheduleSheet->setTitle('Template Jadwal');
        
        // Header untuk jadwal
        $scheduleHeaders = [
            'A1' => 'Nama Dokter',
            'B1' => 'Hari',
            'C1' => 'Jam Mulai (HH:MM)',
            'D1' => 'Jam Selesai (HH:MM)',
            'E1' => 'Ruang',
            'F1' => 'Catatan',
            'G1' => 'Status Aktif (1=Aktif, 0=Tidak)',
            'H1' => 'Keterangan'
        ];
        
        foreach ($scheduleHeaders as $cell => $header) {
            $scheduleSheet->setCellValue($cell, $header);
        }
        
        // Style header jadwal
        $scheduleSheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '70AD47']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);
        
        // Contoh data jadwal
        $scheduleSheet->setCellValue('A2', 'Dr. John Doe');
        $scheduleSheet->setCellValue('B2', 'Senin');
        $scheduleSheet->setCellValue('C2', '08:00');
        $scheduleSheet->setCellValue('D2', '12:00');
        $scheduleSheet->setCellValue('E2', 'Ruang 101');
        $scheduleSheet->setCellValue('F2', 'Praktek pagi');
        $scheduleSheet->setCellValue('G2', '1');
        $scheduleSheet->setCellValue('H2', 'Contoh data - hapus baris ini');
        
        // Auto width untuk kolom jadwal
        foreach (range('A', 'H') as $col) {
            $scheduleSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Sheet 3: Template Video
        $videoSheet = $spreadsheet->createSheet();
        $videoSheet->setTitle('Template Video');
        
        // Header untuk video
        $videoHeaders = [
            'A1' => 'Judul Video',
            'B1' => 'Deskripsi',
            'C1' => 'Nama File Video',
            'D1' => 'Poli',
            'E1' => 'Durasi (menit)',
            'F1' => 'Urutan',
            'G1' => 'Status Aktif (1=Aktif, 0=Tidak)',
            'H1' => 'Keterangan'
        ];
        
        foreach ($videoHeaders as $cell => $header) {
            $videoSheet->setCellValue($cell, $header);
        }
        
        // Style header video
        $videoSheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E74C3C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);
        
        // Contoh data video
        $videoSheet->setCellValue('A1', 'Tutorial Kesehatan');
        $videoSheet->setCellValue('B2', 'Video edukasi tentang kesehatan umum');
        $videoSheet->setCellValue('C2', 'video_kesehatan.mp4');
        $videoSheet->setCellValue('D2', 'Umum');
        $videoSheet->setCellValue('E2', '15');
        $videoSheet->setCellValue('F2', '1');
        $videoSheet->setCellValue('G2', '1');
        $videoSheet->setCellValue('H2', 'Contoh data - hapus baris ini');
        
        // Auto width untuk kolom video
        foreach (range('A', 'H') as $col) {
            $videoSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Sheet 4: Panduan
        $guideSheet = $spreadsheet->createSheet();
        $guideSheet->setTitle('Panduan Import');
        
        // Panduan penggunaan
        $guides = [
            'A1' => 'PANDUAN IMPORT DATA',
            'A3' => '1. DOKTER:',
            'A4' => '   - Nama Dokter: Wajib diisi',
            'A5' => '   - Spesialisasi: Wajib diisi',
            'A6' => '   - Poli: Opsional (Umum, Anak, Kandungan, dll)',
            'A7' => '   - Status Aktif: 1 untuk aktif, 0 untuk tidak aktif',
            'A9' => '2. JADWAL:',
            'A10' => '   - Nama Dokter: Harus sama dengan nama di sheet Dokter',
            'A11' => '   - Hari: Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu',
            'A12' => '   - Jam: Format HH:MM (contoh: 08:00, 14:30)',
            'A13' => '   - Ruang: Opsional',
            'A14' => '   - Catatan: Opsional',
            'A16' => '3. VIDEO:',
            'A17' => '   - Judul Video: Wajib diisi',
            'A18' => '   - Deskripsi: Opsional',
            'A19' => '   - Nama File: Harus sudah ada di folder storage/app/public/videos',
            'A20' => '   - Poli: Opsional (sama dengan poli dokter)',
            'A21' => '   - Durasi: Dalam menit (opsional)',
            'A22' => '   - Urutan: Angka untuk mengurutkan video',
            'A24' => 'CATATAN PENTING:',
            'A25' => '- Jangan mengubah nama kolom header',
            'A26' => '- Hapus baris contoh sebelum import',
            'A27' => '- Pastikan format data sesuai panduan',
            'A28' => '- File video harus diupload manual ke server terlebih dahulu'
        ];
        
        foreach ($guides as $cell => $text) {
            $guideSheet->setCellValue($cell, $text);
        }
        
        // Style panduan
        $guideSheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '2F4F4F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
        ]);
        
        $guideSheet->getStyle('A3:A28')->applyFromArray([
            'font' => ['size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_TOP]
        ]);
        
        // Auto width untuk kolom panduan
        $guideSheet->getColumnDimension('A')->setWidth(80);
        
        // Set active sheet ke dokter
        $spreadsheet->setActiveSheetIndex(0);
        
        // Generate file
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_' . date('Y-m-d_H-i-s') . '.xlsx';
        $filepath = storage_path('app/public/templates/' . $filename);
        
        // Buat direktori jika belum ada
        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }
        
        $writer->save($filepath);
        
        return response()->download($filepath, $filename)->deleteFileAfterSend(true);
    }
    
    /**
     * Import data dari Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls|max:10240' // 10MB
        ]);
        
        try {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            
            $results = [
                'doctors' => ['success' => 0, 'errors' => []],
                'schedules' => ['success' => 0, 'errors' => []],
                'videos' => ['success' => 0, 'errors' => []]
            ];
            
            // Import Dokter
            if ($spreadsheet->getSheetCount() > 0) {
                $doctorSheet = $spreadsheet->getSheet(0);
                $results['doctors'] = $this->importDoctors($doctorSheet);
            }
            
            // Import Jadwal
            if ($spreadsheet->getSheetCount() > 1) {
                $scheduleSheet = $spreadsheet->getSheet(1);
                $results['schedules'] = $this->importSchedules($scheduleSheet);
            }
            
            // Import Video
            if ($spreadsheet->getSheetCount() > 2) {
                $videoSheet = $spreadsheet->getSheet(2);
                $results['videos'] = $this->importVideos($videoSheet);
            }
            
            return redirect()->back()->with('success', 'Import berhasil! Dokter: ' . $results['doctors']['success'] . ', Jadwal: ' . $results['schedules']['success'] . ', Video: ' . $results['videos']['success'])
                ->with('import_results', $results);
                
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error saat import: ' . $e->getMessage());
        }
    }
    
    /**
     * Import data dokter dari sheet
     */
    private function importDoctors($sheet)
    {
        $result = ['success' => 0, 'errors' => []];
        $highestRow = $sheet->getHighestRow();
        
        for ($row = 2; $row <= $highestRow; $row++) {
            $name = trim($sheet->getCell('A' . $row)->getValue());
            $specialization = trim($sheet->getCell('B' . $row)->getValue());
            $poli = trim($sheet->getCell('C' . $row)->getValue());
            $isActive = $sheet->getCell('D' . $row)->getValue();
            
            // Skip baris kosong atau contoh
            if (empty($name) || strpos(strtolower($name), 'contoh') !== false) {
                continue;
            }
            
            // Validasi
            $validator = Validator::make([
                'name' => $name,
                'specialization' => $specialization,
                'poli' => $poli,
                'is_active' => $isActive
            ], [
                'name' => 'required|string|max:255',
                'specialization' => 'required|string|max:255',
                'poli' => 'nullable|string|max:255',
                'is_active' => 'boolean'
            ]);
            
            if ($validator->fails()) {
                $result['errors'][] = "Baris {$row}: " . implode(', ', $validator->errors()->all());
                continue;
            }
            
            try {
                Doctor::create([
                    'name' => $name,
                    'specialization' => $specialization,
                    'poli' => $poli ?: null,
                    'is_active' => $isActive ? true : false
                ]);
                
                $result['success']++;
            } catch (\Exception $e) {
                $result['errors'][] = "Baris {$row}: Error saat menyimpan - " . $e->getMessage();
            }
        }
        
        return $result;
    }
    
    /**
     * Import data jadwal dari sheet
     */
    private function importSchedules($sheet)
    {
        $result = ['success' => 0, 'errors' => []];
        $highestRow = $sheet->getHighestRow();
        
        for ($row = 2; $row <= $highestRow; $row++) {
            $doctorName = trim($sheet->getCell('A' . $row)->getValue());
            $day = trim($sheet->getCell('B' . $row)->getValue());
            $startTime = trim($sheet->getCell('C' . $row)->getValue());
            $endTime = trim($sheet->getCell('D' . $row)->getValue());
            $room = trim($sheet->getCell('E' . $row)->getValue());
            $notes = trim($sheet->getCell('F' . $row)->getValue());
            $isActive = $sheet->getCell('G' . $row)->getValue();
            
            // Skip baris kosong atau contoh
            if (empty($doctorName) || strpos(strtolower($doctorName), 'contoh') !== false) {
                continue;
            }
            
            // Cari dokter
            $doctor = Doctor::where('name', $doctorName)->first();
            if (!$doctor) {
                $result['errors'][] = "Baris {$row}: Dokter '{$doctorName}' tidak ditemukan";
                continue;
            }
            
            // Validasi hari
            $validDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            if (!in_array($day, $validDays)) {
                $result['errors'][] = "Baris {$row}: Hari '{$day}' tidak valid";
                continue;
            }
            
            // Validasi waktu
            try {
                $startTimeFormatted = Carbon::createFromFormat('H:i', $startTime)->format('H:i:s');
                $endTimeFormatted = Carbon::createFromFormat('H:i', $endTime)->format('H:i:s');
            } catch (\Exception $e) {
                $result['errors'][] = "Baris {$row}: Format waktu tidak valid (gunakan HH:MM)";
                continue;
            }
            
            try {
                Schedule::create([
                    'doctor_id' => $doctor->id,
                    'day' => $day,
                    'start_time' => $startTimeFormatted,
                    'end_time' => $endTimeFormatted,
                    'room' => $room ?: null,
                    'notes' => $notes ?: null,
                    'is_active' => $isActive ? true : false
                ]);
                
                $result['success']++;
            } catch (\Exception $e) {
                $result['errors'][] = "Baris {$row}: Error saat menyimpan - " . $e->getMessage();
            }
        }
        
        return $result;
    }
    
    /**
     * Import data video dari sheet
     */
    private function importVideos($sheet)
    {
        $result = ['success' => 0, 'errors' => []];
        $highestRow = $sheet->getHighestRow();
        
        for ($row = 2; $row <= $highestRow; $row++) {
            $title = trim($sheet->getCell('A' . $row)->getValue());
            $description = trim($sheet->getCell('B' . $row)->getValue());
            $fileName = trim($sheet->getCell('C' . $row)->getValue());
            $poli = trim($sheet->getCell('D' . $row)->getValue());
            $duration = $sheet->getCell('E' . $row)->getValue();
            $order = $sheet->getCell('F' . $row)->getValue();
            $isActive = $sheet->getCell('G' . $row)->getValue();
            
            // Skip baris kosong atau contoh
            if (empty($title) || strpos(strtolower($title), 'contoh') !== false) {
                continue;
            }
            
            // Validasi file video ada
            if ($fileName && !Storage::disk('public')->exists('videos/' . $fileName)) {
                $result['errors'][] = "Baris {$row}: File video '{$fileName}' tidak ditemukan di storage";
                continue;
            }
            
            // Validasi
            $validator = Validator::make([
                'title' => $title,
                'description' => $description,
                'file_path' => $fileName ? 'videos/' . $fileName : null,
                'poli' => $poli,
                'duration' => $duration,
                'order' => $order,
                'is_active' => $isActive
            ], [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'file_path' => 'nullable|string',
                'poli' => 'nullable|string|max:255',
                'duration' => 'nullable|integer|min:1',
                'order' => 'nullable|integer|min:0',
                'is_active' => 'boolean'
            ]);
            
            if ($validator->fails()) {
                $result['errors'][] = "Baris {$row}: " . implode(', ', $validator->errors()->all());
                continue;
            }
            
            try {
                Video::create([
                    'title' => $title,
                    'description' => $description ?: null,
                    'file_path' => $fileName ? 'videos/' . $fileName : null,
                    'poli' => $poli ?: null,
                    'duration' => $duration ?: null,
                    'order' => $order ?: 0,
                    'is_active' => $isActive ? true : false
                ]);
                
                $result['success']++;
            } catch (\Exception $e) {
                $result['errors'][] = "Baris {$row}: Error saat menyimpan - " . $e->getMessage();
            }
        }
        
        return $result;
    }
}