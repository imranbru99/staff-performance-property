<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertyCrew extends Model
{
    protected $table = 'b0428_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'emergency_name', 'language_name', 'hired_on', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean', 'hired_on' => 'date'];
}
