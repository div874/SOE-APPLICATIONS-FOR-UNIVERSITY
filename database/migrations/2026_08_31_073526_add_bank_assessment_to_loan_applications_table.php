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
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->integer('credit_score')->nullable()->after('enrollment_status');
            $table->string('co_signer_name')->nullable()->after('credit_score');
            $table->decimal('co_signer_income', 12, 2)->nullable()->after('co_signer_name');
            $table->string('eligibility_rating')->default('Under Assessment')->after('co_signer_income'); // Under Assessment, High, Moderate, Low, Ineligible
            $table->string('bank_status')->default('Under Review')->after('eligibility_rating'); // Under Review, Pre-Approved, Approved, Rejected, More Info Needed
            $table->decimal('emi_amount', 12, 2)->nullable()->after('bank_status');
            $table->date('repayment_start_date')->nullable()->after('emi_amount');
            $table->text('bank_decision_notes')->nullable()->after('repayment_start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn([
                'credit_score',
                'co_signer_name',
                'co_signer_income',
                'eligibility_rating',
                'bank_status',
                'emi_amount',
                'repayment_start_date',
                'bank_decision_notes',
            ]);
        });
    }
};
