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
        Schema::create('Student', function (Blueprint $table) {
            $table->id();
            $table->string('Nim',20)->unique();
            $table->string('Name',100)->unique();
            $table->enum('Gender',['P','L'])->unique();
            $table->string('DOMISILI',100)->unique();
            $table->year('Angkatan');
            $table->string('Prodi',100)->unique();
            $table->string('Fakultas',100)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};
