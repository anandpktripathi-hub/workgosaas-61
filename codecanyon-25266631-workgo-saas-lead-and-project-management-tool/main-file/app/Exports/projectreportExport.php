<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class projectreportExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }

    public function headings(): array
    {
        return [
            "ID",
            "Name",
            "price",
            "start_date",
            "due_date",
            "client",
            "description",
            "status",
            "Created At",
            "Updated At",
        ];
    }
}
