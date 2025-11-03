<?php

namespace App\Exports;

use App\Models\Leads;
use App\Models\Leadsource;
use App\Models\Leadstages;
use App\Models\Projects;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class leadExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $data = Leads::where('created_by', '=', Auth::user()->creatorId())->get();

        foreach($data as $key => $value){
            unset($value->id, $value->created_by, $value->item_order, $value->created_at, $value->updated_at);

            $client_name           = Projects::taxRate($value->client);
            $stage_name            = Leadstages::ls_name($value->stage);
            $owner_name            = User::owner_name($value->owner);
            $source_name           = Leadsource::source_name($value->source);

            $data[$key]["name"]    = $value->name;
            $data[$key]["price"]   = $value->price;
            $data[$key]["stage"]   = $stage_name;
            $data[$key]["owner"]   = $owner_name;
            $data[$key]["client"]  = $client_name;
            $data[$key]["source"]  = $source_name;
            $data[$key]["notes"]   = $value->notes;
        }
        return $data;
    }

    public function headings(): array
    {
        return [
            "Name",
            "Price",
            "Stage",
            "Owner",
            "client",
            "Source",
            "Notes",
        ];
    }
}
