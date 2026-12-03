<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0428_supply', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->unsignedInteger('lead_days')->default(0);
            $table->unsignedInteger('min_order')->default(0);
            $table->date('contract_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0428_supply');
    }
};
