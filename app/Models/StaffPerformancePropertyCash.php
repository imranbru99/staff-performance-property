<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformancePropertyCash extends Model
{
    protected $table = 'b0428_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'net_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
