<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MasterItemsExport extends DefaultValueBinder implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithColumnFormatting,
    WithCustomValueBinder,
    WithStrictNullComparison,
    WithStyles,
    ShouldAutoSize
{
    private int $number = 0;

    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        return MasterItem::filter($this->filters)
            ->with(['categories' => fn ($q) => $q->orderBy('nama')])
            ->orderBy('id');
    }

    public function headings(): array
    {
        return ['No', 'Nama Kategori', 'Nama Items', 'Nama Supplier', 'Harga', 'Laba (%)', 'Harga Jual'];
    }

    public function map($item): array
    {
        return [
            ++$this->number,
            $item->categories->pluck('nama')->implode(', ') ?: '-',
            $item->nama,
            $item->supplier,
            (int) $item->harga_beli,
            (int) $item->laba,
            (int) round($item->harga_beli + $item->harga_beli * $item->laba / 100),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0',
            'G' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    /**
     * Store all text literally, so a name starting with "=" is never run as a formula.
     */
    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
