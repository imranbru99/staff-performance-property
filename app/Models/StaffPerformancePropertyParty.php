<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertyParty extends Model
{
    protected $table = 'b0428_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'quantity_count', 'tax_amount', 'condition_note'];

    protected $casts = ['since_on' => 'date', 'tax_amount' => 'decimal:2'];
}
