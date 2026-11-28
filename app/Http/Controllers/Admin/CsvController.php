<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Csv\Exchange;
use App\Admin\Resources\Registry;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvController extends Controller
{
    public function export(string $resource): StreamedResponse
    {
        $class = Registry::find($resource);
        abort_unless($class && isset(Exchange::RESOURCES[$resource]) && $class::allows(auth()->user()), 404);

        return response()->streamDownload(function () use ($resource) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8 (₱, é) correctly
            foreach (Exchange::exportRows($resource) as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, "{$resource}-".now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function template(string $resource): StreamedResponse
    {
        $class = Registry::find($resource);
        abort_unless($class && isset(Exchange::RESOURCES[$resource]) && $class::allows(auth()->user()), 404);

        return response()->streamDownload(function () use ($resource) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, Exchange::columns($resource));
            fclose($out);
        }, "{$resource}-template.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
