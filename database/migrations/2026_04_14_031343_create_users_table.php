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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->String('FullName');
            $table->String('Email')->unique();
            $table->String('Password')->default('12345678');
            $table->foreignId('Role_id')->constrained();
            $table->String('Avatar');
            $table->date('BirthDate');
            $table->String('Gender');
            $table->String('PhoneNumber');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
