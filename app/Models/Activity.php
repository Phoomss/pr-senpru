<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $primaryKey = 'activity_id';

    protected $fillable = [
        'program_id',
        'title_th',
        'descript_th',
        'activity_date',
    ];
}
