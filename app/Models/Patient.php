<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [

        'patient_id',
        'name',
        'age',
        'gender',
        'mobile_no',
        'weight',
        'height',
        'blood_group',
        'doctor',
        'visit_date',
        'reason_for_visit',
        'bp',
        'temperature',
        'notes',

    ];
}
