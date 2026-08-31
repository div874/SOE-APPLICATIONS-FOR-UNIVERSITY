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
        Schema::create('disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->onDelete('cascade');
            $table->string('tranche_name'); // e.g. "Tranche 1 (Tuition Fee)", "Tranche 2 (Living Expenses)"
            $table->decimal('amount', 12, 2);
            $table->date('scheduled_date');
            $table->string('status')->default('Scheduled'); // Scheduled, In Progress, Disbursed
            $table->string('transaction_ref')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disbursements');
    }
};
