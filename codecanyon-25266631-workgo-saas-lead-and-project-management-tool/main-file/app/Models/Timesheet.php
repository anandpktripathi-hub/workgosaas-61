<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'task_id',
        'date',
        'time',
        'remark',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function project()
    {
        return $this->hasOne('App\Models\Projects', 'id', 'project_id');
    }


    public static function project_nm($project_name)
    {
        $taxArr  = explode(',', $project_name);
        $lead = 0;
        foreach($taxArr as $tax)
        {
            $tax     = Projects::find($tax);
            $lead = isset($tax->name)?$tax->name:'';
        }

        return $lead;
    }

}
