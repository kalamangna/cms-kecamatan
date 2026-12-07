<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Setting;
use App\Models\VillageDirectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DatasetController extends Controller
{
    public function index(Request $request)
    {
        $query = Dataset::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('year', 'like', "%{$search}%")
                    ->orWhere('source', 'like', "%{$search}%");
            });
        }

        $datasets = $query->paginate(10)->withQueryString();

        return view('datasets.index', compact('datasets'));
    }

    public function download($type)
    {
        $format = 'csv';

        if (str_ends_with($type, '-xlsx')) {
            $format = 'xlsx';
            $cleanKey = str_replace('-xlsx', '', $type);
        } else {
            $cleanKey = $type;
        }

        $dataset = is_numeric($cleanKey)
            ? Dataset::find($cleanKey)
            : Dataset::where('slug', $cleanKey)->orWhere('slug', 'LIKE', "%{$cleanKey}%")->first();

        $sourceTable = $dataset?->source_table ?? 'village_directories';
        $selectedColumns = $dataset?->selected_columns;
        $datasetTitle = $dataset?->title ?? 'Daftar Desa dan Kelurahan Binaan Kecamatan';

        if ($sourceTable === 'manual' && $dataset) {
            $filePath = $format === 'xlsx' ? $dataset->file_xlsx : ($dataset->file_csv ?: $dataset->file_pdf);
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                return Storage::disk('public')->download($filePath);
            }
            abort(404);
        }

        $villageName = Setting::where('key', 'village_name')->value('value') ?? 'Kecamatan';
        $villageSlug = Str::slug($villageName) ?: 'kecamatan';
        $titleSlug = Str::slug($datasetTitle, '_') ?: 'dataset';
        $baseFileName = "{$titleSlug}_kecamatan_{$villageSlug}_".date('Ymd_His');

        $columnMap = [
            'name' => 'Nama Wilayah',
            'type' => 'Jenis Wilayah',
            'head_name' => 'Kepala Desa atau Lurah',
            'website_url' => 'Website Resmi',
            'area_sq_km' => 'Luas Wilayah Km2',
            'population_count' => 'Jumlah Penduduk',
        ];

        $activeCols = is_array($selectedColumns) && count($selectedColumns) > 0
            ? $selectedColumns
            : array_keys($columnMap);

        $headers = ['No'];
        foreach ($activeCols as $col) {
            $headers[] = $columnMap[$col] ?? ucfirst($col);
        }

        $villages = VillageDirectory::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        if ($format === 'csv') {
            $fileName = "{$baseFileName}.csv";

            return response()->stream(function () use ($activeCols, $headers, $villages) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, $headers, ';');

                $no = 1;
                foreach ($villages as $village) {
                    $row = [$no++];
                    foreach ($activeCols as $col) {
                        $row[] = match ($col) {
                            'name' => $village->name,
                            'type' => ucfirst($village->type),
                            'head_name' => $village->head_name ?? '-',
                            'website_url' => $village->website_url ?? '-',
                            'area_sq_km' => $village->area_sq_km ?? '-',
                            'population_count' => $village->population_count ?? '-',
                            default => '-',
                        };
                    }
                    fputcsv($file, $row, ';');
                }
                fclose($file);
            }, 200, [
                'Content-type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$fileName}",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]);
        }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Wilayah Binaan');

        $sheet->setCellValue('A1', strtoupper($datasetTitle));
        $sheet->setCellValue('A2', 'Pemerintah Kecamatan '.ucwords($villageName).' Kabupaten Sinjai');
        $sheet->setCellValue('A3', 'Diunduh pada '.now()->locale('id')->translatedFormat('d F Y H:i'));
        $sheet->fromArray($headers, null, 'A5');

        $lastColumnLetter = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A5:{$lastColumnLetter}5")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
        ]);

        $no = 1;
        $rowNum = 6;
        foreach ($villages as $village) {
            $row = [$no++];
            foreach ($activeCols as $col) {
                $row[] = match ($col) {
                    'name' => $village->name,
                    'type' => ucfirst($village->type),
                    'head_name' => $village->head_name ?? '-',
                    'website_url' => $village->website_url ?? '-',
                    'area_sq_km' => $village->area_sq_km ?? '-',
                    'population_count' => $village->population_count ?? '-',
                    default => '-',
                };
            }
            $sheet->fromArray($row, null, 'A'.$rowNum);
            $rowNum++;
        }

        for ($colIdx = 1; $colIdx <= count($headers); $colIdx++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, "{$baseFileName}.xlsx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
