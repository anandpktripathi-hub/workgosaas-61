<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefferalSettings extends Model
{
    use HasFactory;

    public $table = 'referral_settings';

    protected $fillable = [
        'percentage',
        'minimum_threshold_amount',
        'is_enable',
        'guideline',
        'created_by',
    ];
}
