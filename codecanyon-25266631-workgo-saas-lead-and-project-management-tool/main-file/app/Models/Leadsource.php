<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leadsource extends Model
{
    protected $fillable = [
        'name', 'created_by',
    ];


    protected $hidden = [

    ];

    public static function source_name($id)
    {
        $taxArr  = explode(',', $id);
        $taxRate = 0;
        foreach($taxArr as $tax)
        {
            $tax     = Leadsource::find($tax);

            $taxRate = $tax->name;
        }

        return $taxRate;
    }
}
