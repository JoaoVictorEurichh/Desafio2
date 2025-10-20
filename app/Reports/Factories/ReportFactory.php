<?php

namespace App\Reports\Factories;

use App\Interfaces\ReportInterface;
use App\Reports\Implementations\CsvReport;
use App\Reports\Implementations\PdfReport;
use App\Reports\Implementations\JsonReport;
use InvalidArgumentException;

class ReportFactory
{
    public function createReport(string $type): ReportInterface
    {
        return match (strtolower($type)) {
            'pdf' => new PdfReport(),
            'csv' => new CsvReport(),
            'json' => new JsonReport(),
            default => throw new InvalidArgumentException("Tipo de relatório '{$type}' não suportado."),
        };
    }
}