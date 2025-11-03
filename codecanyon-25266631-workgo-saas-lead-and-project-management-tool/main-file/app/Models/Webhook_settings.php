<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook_settings extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'url',
        'method',
        'created_by',
    ];

    public static $module = [
        'New Lead' => 'New Lead',
        'New Estimation' => 'New Estimation',
        'New Project' => 'New Project',
        'New Task' => 'New Task',
        'Task Moved' => 'Task Moved',
        'New Task Comment' => 'New Task Comment',
        'New Milestone' => 'New Milestone',
        'Milestone Status Updated' => 'Milestone Status Updated',
        'New Invoice' => 'New Invoice',
        'Invoice Status Update' => 'Invoice Status Update'
    ];

    public static $method = [
        'GET' => 'GET',
        'POST' => 'POST'
    ];
}
