<?php

namespace App\Actions\Exports;

use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * shortcut: callers collect rows in memory before writing; switch to a
 * streaming writer when exports regularly exceed ~50k rows.
 */
class ExportData
{
    /**
     * Write the rows to an Excel workbook and return it as a download.
     *
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, mixed>>  $rows
     */
    public function spreadsheet(string $filename, string $title, array $headings, array $rows): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($title);
        $sheet->fromArray($headings, null, 'A1');
        $sheet->fromArray($rows, null, 'A2');
        $sheet->getStyle('A1:'.$sheet->getHighestColumn().'1')->getFont()->setBold(true);

        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $path = $this->temporaryPath();
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    /**
     * Render the rows to a PDF and return it as a download.
     *
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, mixed>>  $rows
     */
    public function pdf(string $filename, string $title, array $headings, array $rows): BinaryFileResponse
    {
        $pdf = Pdf::loadView('exports.table', [
            'title' => $title,
            'headings' => $headings,
            'rows' => $rows,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $path = $this->temporaryPath();

        if (file_put_contents($path, $pdf->output()) === false) {
            throw new RuntimeException('Unable to write the PDF export file.');
        }

        return response()->download($path, $filename, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend();
    }

    private function temporaryPath(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'export-');

        if ($path === false) {
            throw new RuntimeException('Unable to create a temporary export file.');
        }

        return $path;
    }
}
