<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertyDiary extends Model
{
    protected $table = 'b0428_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'public_flag', 'diary_note', 'closed_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'closed_flag' => 'boolean'];
}
