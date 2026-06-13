<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birthdate');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->string('civil_status')->nullable();
            $table->string('address');
            $table->string('contact_number')->nullable();
            $table->unsignedBigInteger('household_id')->nullable();
            $table->timestamps();
            
            $table->foreign('household_id')
                ->references('id')
                ->on('households')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};