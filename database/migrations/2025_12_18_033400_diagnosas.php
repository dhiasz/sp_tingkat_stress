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
    Schema::create('diagnosas', function (Blueprint $table) {
    $table->id();
    $table->string('kode_diagnosa')->unique();
    $table->string('nama_diagnosa');
    $table->float('cf_min');
    $table->float('cf_max');
    $table->text('saran');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
