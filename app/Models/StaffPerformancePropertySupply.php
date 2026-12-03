<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertySupply extends Model
{
    protected $table = 'b0428_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'lead_days', 'min_order', 'contract_until'];

    protected $casts = ['contract_until' => 'date'];
}
