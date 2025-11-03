<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BugStatus extends Model
{
    protected $fillable = [
        'title',
        'created_by',
        'order',
    ];

    public function bugs($project_id)
    {
        // return Bug::where('status', '=', $this->id)->where('project_id', '=', $project_id)->orderBy('order')->get();
        $project_data = Projects::find($project_id);
        $user = User::find($project_data->created_by);
        if ($user->type === 'company' || $user->type === 'client') {
            // Companies and clients can see all bugs of a project
            return Bug::where('status', $this->id)->where('project_id', '=', $project_id)->orderBy('order')->get();
        } else {
            return Bug::where('status', '=', $this->id)
                ->where('project_id', '=', $project_id)
                ->where('assign_to', '=', $user->id)
                ->orderBy('order')
                ->get();
        }
    }

     public function assign_bugs($project_id)
    {
        return Bug::where('status', '=', $this->id)->where('project_id', '=', $project_id)->where('assign_to','=',\Auth::user()->id)->orderBy('order')->get();
    }
}
