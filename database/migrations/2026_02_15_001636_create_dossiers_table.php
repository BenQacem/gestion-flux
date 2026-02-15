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
    Schema::create('dossiers', function (Blueprint $table) {
        $table->id();

        $table->string('reference')->unique(); // رقم الملف
        $table->string('patient_name');        // اسم المريض
        $table->date('date_of_birth')->nullable();
        $table->string('status')->default('en_attente');

        $table->foreignId('service_id')
              ->constrained('services')
              ->onDelete('cascade');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};
