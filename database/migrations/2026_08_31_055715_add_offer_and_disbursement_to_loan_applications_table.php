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
            $table->decimal('offer_amount', 12, 2)->nullable()->after('status');
            $table->decimal('interest_rate', 5, 2)->nullable()->after('offer_amount');
            $table->integer('repayment_months')->nullable()->after('interest_rate');
            $table->string('offer_status')->default('Pending')->after('repayment_months'); // Pending, Offered, Accepted, Declined
            $table->string('disbursement_status')->default('Not Started')->after('offer_status'); // Not Started, In Progress, Disbursed
            $table->string('bank_name')->nullable()->after('disbursement_status');
            $table->string('account_no')->nullable()->after('bank_name');
            $table->string('ifsc_code')->nullable()->after('account_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn([
                'offer_amount',
                'interest_rate',
                'repayment_months',
                'offer_status',
                'disbursement_status',
                'bank_name',
                'account_no',
                'ifsc_code'
            ]);
        });
    }
};
