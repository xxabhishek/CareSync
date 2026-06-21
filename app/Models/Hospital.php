<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name', 'slug',
    ];

    public function doctors()
    {
        return $this->belongsToMany(User::class, 'hospital_doctor', 'hospital_id', 'doctor_id');
    }
    public function hospitals()
    {
        return $this->belongsToMany(
            Hospital::class,
            'hospital_doctor',
            'doctor_id',
            'hospital_id'
        );
    }
}
