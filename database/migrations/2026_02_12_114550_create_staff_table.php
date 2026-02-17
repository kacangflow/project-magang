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
        Schema::create('staff', function (Blueprint $table) {
    $table->id();

    // 🔥 RELASI KE TABLE ADMINS (AKUN LOGIN)
    $table->foreignId('admin_id')
          ->nullable()
          ->constrained('admins')
          ->nullOnDelete();

    $table->string('name');
    $table->string('role')->index(); 
    $table->string('level')->nullable();
    $table->string('commission_type')->nullable();
    $table->integer('commission_value')->default(0);
    $table->boolean('status')->default(true)->index();

    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
