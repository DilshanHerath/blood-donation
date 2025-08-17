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
        Schema::create('donor_donations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_blood_bank')->default(false);
            $table->foreignId('hospital_id')->nullable()->constrained()->onDelete('set null');
            $table->string('blood_type');
            $table->date('donation_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donor_donations');
    }
};
