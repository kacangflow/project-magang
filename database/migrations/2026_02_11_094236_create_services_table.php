<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {

            $table->id();

            // ===== BASIC INFO =====
            $table->string('code')->unique(); 
            $table->string('user');          // sesuai form name
            $table->string('phone', 20);
            $table->string('tech');          // sesuai form name

            $table->text('problem')->nullable();

            // ===== FINANCIAL =====
            $table->unsignedBigInteger('price');
            $table->string('garansi')->nullable();

            // ===== DATE =====
            $table->date('date');            // sesuai form name

            // ===== STATUS =====
            $table->enum('status', ['Proses','Selesai','Komplain'])
                  ->default('Proses');

            $table->enum('payment', ['cash','transfer','split'])
                  ->default('cash');

            $table->boolean('complain')->default(false);

            // ===== INDEX =====
            $table->index('code');
            $table->index('status');
            $table->index('date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
