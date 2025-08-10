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
       Schema::create('devices', function (Blueprint $table) {
    $table->id();
    $table->string('serial_number')->unique();
    $table->string('name');
    $table->enum('type', ['gps', 'fuel', 'engine', 'cargo']);
    $table->enum('gps_type', ['gsm', 'satellite'])->nullable();
    $table->text('specifications')->nullable();
    $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
    $table->unsignedBigInteger('truck_id')->nullable();
    $table->timestamps();

    $table->foreign('truck_id')->references('id')->on('trucks')->onDelete('set null');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
