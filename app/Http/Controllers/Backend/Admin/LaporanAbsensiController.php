<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsensiManual;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Sesi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf;

class LaporanAbsensiController extends Controller
{
   public function index()
   {

    $kelas = Kelas::all();
    $sesi = Sesi::all();
    // $guru = AbsensiManual::with('jadwal.guru')
    // ->get()
    // ->pluck('jadwal.guru')
    // ->unique('id')
    // ->values();
    $guru = Guru::all();
    $mapel = Mapel::all();
    $siswa = Siswa::all();
    
    return view ('Backend.Admin.laporan_absen.index',compact('kelas','sesi','guru','mapel','siswa'));
   }

public function filterAbsensi(Request $request)
{
    $base = AbsensiManual::with([
        'jadwal.kelas',
        'jadwal.mapel',
        'jadwal.sesi',
        'jadwal.guru'
    ]);

    // =====================
    // FILTER GLOBAL
    // =====================
    $applyFilter = function ($query) use ($request) {
        $query->whereHas('jadwal', function ($q) use ($request) {

            if ($request->guru) {
                $q->where('guru_id', $request->guru);
            }

            if ($request->kelas) {
                $q->where('kelas_id', $request->kelas);
            }

            if ($request->mapel) {
                $q->where('mapel_id', $request->mapel);
            }

            if ($request->sesi) {
                $q->where('sesi_id', $request->sesi);
            }
        });

        if ($request->bulan) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        if ($request->tahun) {
            $query->whereYear('tanggal', $request->tahun);
        }
    };

    // =====================
    // KELAS
    // =====================
    $kelas = (clone $base);
    $applyFilter($kelas);

    $kelas = $kelas->get()
        ->pluck('jadwal.kelas')
        ->filter()
        ->unique('id')
        ->values();

    // =====================
    // GURU
    // =====================
    $guru = (clone $base);
    $applyFilter($guru);

    $guru = $guru->get()
        ->pluck('jadwal.guru')
        ->filter()
        ->unique('id')
        ->values();

    // =====================
    // MAPEL
    // =====================
    $mapel = (clone $base);
    $applyFilter($mapel);

    $mapel = $mapel->get()
        ->pluck('jadwal.mapel')
        ->filter()
        ->unique('id')
        ->values();

    // =====================
    // SESI
    // =====================
    $sesi = (clone $base);
    $applyFilter($sesi);

    $sesi = $sesi->get()
        ->pluck('jadwal.sesi')
        ->filter()
        ->unique('id')
        ->values();

    return response()->json([
        'kelas' => $kelas,
        'guru' => $guru,
        'mapel' => $mapel,
        'sesi' => $sesi,
    ]);
}

public function exportPdf(Request $request)
{
$data = AbsensiManual::with([
    'jadwal.kelas',
    'jadwal.mapel',
    'jadwal.guru',
    'siswa'
])
->whereHas('jadwal', function ($q) use ($request) {
    if ($request->guru) $q->where('guru_id', $request->guru);
    if ($request->kelas) $q->where('kelas_id', $request->kelas);
    if ($request->mapel) $q->where('mapel_id', $request->mapel);
    if ($request->sesi) $q->where('sesi_id', $request->sesi);
})
->whereExists(function ($q) {
    $q->select(DB::raw(1))
      ->from('jadwal_siswa')
      ->whereColumn('jadwal_siswa.jadwal_guru_id', 'absensi_manuals.jadwal_id')
      ->whereColumn('jadwal_siswa.siswa_id', 'absensi_manuals.siswa_id');
})
->whereMonth('tanggal', $request->bulan)
->whereYear('tanggal', $request->tahun)
->get();

    $grouped = $data->groupBy('siswa_id');

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // =====================
    // HELPER CELL
    // =====================
    function cell($colIndex, $row) {
        return Coordinate::stringFromColumnIndex($colIndex) . $row;
    }

    // =====================
    // NAMA BULAN
    // =====================
    $namaBulan = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    $bulan = (int)$request->bulan;
    $tahun = (int)$request->tahun;
    $bulanText = $namaBulan[$bulan] ?? '';

    // =====================
    // HITUNG MINGGU
    // =====================
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    $totalWeeks = ceil($daysInMonth / 7);

    // =====================
    // HEADER
    // =====================
    $sheet->setCellValue('A1', 'LAPORAN ABSENSI SISWA');
    $sheet->mergeCells('A1:Z1');

    $first = $data->first();

    $sheet->setCellValue('A3', 'Mapel : '.($first?->jadwal?->mapel?->nama_mapel ?? '-'));
    $sheet->setCellValue('A4', 'Kelas : '.($first?->jadwal?->kelas?->nama_kelas ?? '-'));
    $sheet->setCellValue('A5', 'Guru  : '.($first?->jadwal?->guru?->nama ?? '-'));

    // =====================
    // HEADER TABLE
    // =====================
    $sheet->setCellValue('A7', 'No');
    $sheet->setCellValue('B7', 'Nama');

    $endColIndex = 2 + $totalWeeks;
    $endCol = Coordinate::stringFromColumnIndex($endColIndex);

    $sheet->mergeCells("C7:{$endCol}7");
    $sheet->setCellValue('C7', 'Bulan '.$bulanText);

    // minggu header
    $colIndex = 3;
    for ($i = 1; $i <= $totalWeeks; $i++) {
        $sheet->setCellValue(cell($colIndex++, 8), "M-$i");
    }

    // total column
    $totalColIndex = 3 + $totalWeeks;
    $totalCol = Coordinate::stringFromColumnIndex($totalColIndex);

    $sheet->setCellValue($totalCol.'7', 'Total Kehadiran');

    // =====================
    // DATA
    // =====================
    $row = 9;
    $no = 1;

    foreach ($grouped as $records) {

        $sheet->setCellValue("A$row", $no++);
        $sheet->setCellValue("B$row", $records->first()->siswa->nama);

        // init minggu
        $weekData = [];
        for ($i = 1; $i <= $totalWeeks; $i++) {
            $weekData[$i] = '';
        }

        foreach ($records as $r) {
            $week = ceil(date('d', strtotime($r->tanggal)) / 7);
            if ($week <= $totalWeeks) {
                $weekData[$week] = $r->status;
            }
        }

        $colIndex = 3;
        $total = 0;

        foreach ($weekData as $w) {
            $sheet->setCellValue(cell($colIndex++, $row), $w);
            if ($w == 'Hadir') $total++;
        }

        $sheet->setCellValue($totalCol.$row, $total);

        $row++;
    }

    // =====================
    // STYLE
    // =====================
    $lastRow = $row - 1;

    $style = [
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical'   => Alignment::VERTICAL_CENTER,
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
            ],
        ],
    ];

    $sheet->getStyle("A7:{$totalCol}{$lastRow}")->applyFromArray($style);

    // bold
    $sheet->getStyle("A1")->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle("A7:{$totalCol}8")->getFont()->setBold(true);

    // center title
    $sheet->getStyle("A1")->getAlignment()->setHorizontal('center');

    // auto width
    foreach (range('A', $totalCol) as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
$backRow = $lastRow + 3;

// merge area button
// merge di kanan
$sheet->mergeCells("{$totalCol}{$backRow}:{$totalCol}{$backRow}");

// isi text
$sheet->setCellValue("{$totalCol}{$backRow}", '← Kembali');

// hyperlink
$sheet->getCell("{$totalCol}{$backRow}")
    ->getHyperlink()
    ->setUrl(route('laporanabsensi.index'));

// align kanan + tengah
$sheet->getStyle("{$totalCol}{$backRow}")
    ->getAlignment()
    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

// styling
$sheet->getStyle("{$totalCol}{$backRow}")->applyFromArray([
    'font' => [
        'bold' => true,
        'size' => 18,
        'color' => ['rgb' => 'FFFFFF'],
        'underline' => Font::UNDERLINE_NONE, // 🔥 WAJIB DI SINI
    ],
    'alignment' => [
        'horizontal' => 'center',
        'vertical' => 'center',
    ],
   
]);

// tinggi biar keliatan button
$sheet->getRowDimension($backRow)->setRowHeight(25);

// hilangkan underline link

    // =====================
    // EXPORT PDF
    // =====================
    IOFactory::registerWriter('Pdf', Mpdf::class);

    $writer = IOFactory::createWriter($spreadsheet, 'Pdf');

    header('Content-Type: application/pdf');
    header('Content-Disposition: inline;filename="laporan-absensi.pdf"');

    $writer->save('php://output');
}
}
