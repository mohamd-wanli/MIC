<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class AnnualRegistryExport extends StringValueBinder implements FromCollection, WithHeadings, WithCustomValueBinder
{
    public function __construct(private Collection $rows) {}

    public function headings(): array
    {
        return ['الرقم السنوي', 'المبنى', 'رقم الطالب المحلي', 'اسم الطالب'];
    }

    public function collection(): Collection
    {
        return $this->rows->map(fn ($row) => [$row->year_number, $row->branch, $row->source_id, $row->fullname]);
    }
}
