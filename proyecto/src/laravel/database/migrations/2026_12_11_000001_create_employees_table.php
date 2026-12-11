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
        Schema::create('employees', function (Blueprint $table) {
            // Clave primaria propia, sin autoincremento
            $table->integer('emp_id')->primary();
            $table->string('emp_firstname', 100);
            $table->string('emp_lastname', 100);
            $table->date('emp_birth_date');
            $table->date('emp_hire_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
