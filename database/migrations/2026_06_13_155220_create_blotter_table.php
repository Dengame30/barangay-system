<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blotter', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complainant_id');
            $table->unsignedBigInteger('respondent_id')->nullable();
            $table->unsignedBigInteger('officer_id')->nullable();
            $table->string('incident_type');
            $table->text('description');
            $table->date('incident_date');
            $table->enum('status', ['open', 'ongoing', 'resolved', 'closed'])->default('open');
            $table->timestamps();
            
            $table->foreign('complainant_id')
                ->references('id')
                ->on('residents')
                ->onDelete('cascade');
                
            $table->foreign('respondent_id')
                ->references('id')
                ->on('residents')
                ->onDelete('set null');
                
            $table->foreign('officer_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blotter');
    }
};