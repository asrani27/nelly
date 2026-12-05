<?php

namespace App\Services;

use Illuminate\Http\Response;

class CsvExportService
{
    /**
     * Generate downloadable CSV response with Excel BOM.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, mixed>>  $rows
     */
    public function download(string $filename, array $headers, array $rows): Response
    {
        $output = "\xEF\xBB\xBF"; // UTF-8 BOM
        $output .= implode(',', array_map(fn ($h) => '"'.str_replace('"', '""', $h).'"', $headers))."\n";

        foreach ($rows as $row) {
            $escaped = array_map(function ($col) {
                if (is_numeric($col)) {
                    return $col;
                }

                return '"'.str_replace('"', '""', (string) $col).'"';
            }, $row);
            $output .= implode(',', $escaped)."\n";
        }

        return response($output, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
