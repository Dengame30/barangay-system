<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resident_id');
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->enum('type', ['clearance', 'residency', 'indigency']);
            $table->string('purpose')->nullable();
            $table->string('or_number')->nullable();
            $table->decimal('amount', 8, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'released'])->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
            
            $table->foreign('resident_id')
                ->references('id')
                ->on('residents')
                ->onDelete('cascade');
                
            $table->foreign('processed_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};