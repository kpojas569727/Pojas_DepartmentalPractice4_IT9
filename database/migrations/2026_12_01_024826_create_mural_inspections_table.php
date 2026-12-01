<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mural_inspections', function (Blueprint $table) {
            $table->id();
            $table->string('mural_code', 100)->unique();
            $table->string('mural_name', 100);
            $table->string('site_type');
            $table->date('inspection_date', 100);
            $table->string('condition', 100);
            $table->unsignedInteger('affected_area_percent');
            $table->text('inspection_notes');
            $table->string('follow_up_priority');


            $table->timestamps();
            $table->unique(['mural_code', 'inspection_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mural_inspections');
    }
};
