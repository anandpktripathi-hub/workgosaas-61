<?php

namespace App\Exports;
use App\Models\Projects;
use App\Models\Timesheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class timesheetExport implements FromCollection,WithHeadings
{

       public function collection()
    {
        // $data = Timesheet::get();
        $user        = \Auth::user();
        $project_ids = $user->projects->pluck('id')->toArray();
        if($user->type == 'company') {
            $data = Timesheet::whereIn('project_id', $project_ids)->get();
        }
        elseif($user->type == 'client') {
            $client_project = Projects::where('client', '=', $user->id)->pluck('id')->toArray();
            $data     = Timesheet::whereIn('project_id', $client_project)->get();
        }
        else {
            $data = Timesheet::whereIn('project_id', $project_ids)->where('user_id', '=', $user->id)->get();
        }

        foreach($data as $k => $Timesheet) {
            unset($Timesheet->id, $Timesheet->created_by, $Timesheet->remark, $Timesheet->created_at, $Timesheet->updated_at);

            $pro_nm    = Timesheet::project_nm($Timesheet->project_id);
            $user_name = Projects::taxRate($Timesheet->user_id);
            $task_name = Projects::task_nm($Timesheet->task_id);

            $data[$k]["project_id"] = $pro_nm;
            $data[$k]["user_id"]    = $user_name;
            $data[$k]["task_id"]    = $task_name;
            $data[$k]["date"]       = $Timesheet->date;
            $data[$k]["hours"]      = $Timesheet->hours;
        }
        return $data;
    }

    public function headings(): array
    {
        return [
            "project Name",
            "user",
            "task",
            "date",
            "hours",
        ];
    }
}
