<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0428_crew', function (Blueprint $table) {
            $table->id();
            $table->string('skill_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('emergency_name');
            $table->string('language_name');
            $table->date('hired_on')->nullable();
            $table->unsignedInteger('hours_week')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0428_crew');
    }
};
