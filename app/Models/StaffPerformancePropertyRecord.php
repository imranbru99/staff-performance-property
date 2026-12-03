<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertyRecord extends Model
{
    protected $table = 'b0428_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'property_note', 'reference_code'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean'];
}
