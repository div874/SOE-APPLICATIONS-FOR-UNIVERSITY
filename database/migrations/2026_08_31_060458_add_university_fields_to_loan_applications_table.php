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
            $table->string('admission_status')->default('Pending Verification')->after('ifsc_code'); // Pending Verification, Confirmed, Conditional Offer, Rejected
            $table->decimal('tuition_fee', 12, 2)->nullable()->after('admission_status');
            $table->decimal('living_expenses', 12, 2)->nullable()->after('tuition_fee');
            $table->string('fee_structure_doc')->nullable()->after('living_expenses');
            $table->string('university_recommendation')->default('Under Review')->after('fee_structure_doc'); // Under Review, Highly Recommended, Recommended, Not Recommended
            $table->text('university_notes')->nullable()->after('university_recommendation');
            $table->string('enrollment_status')->default('Not Enrolled')->after('university_notes'); // Not Enrolled, Enrolled, Pending Fee Payment, Graduated, Withdrawn
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn([
                'admission_status',
                'tuition_fee',
                'living_expenses',
                'fee_structure_doc',
                'university_recommendation',
                'university_notes',
                'enrollment_status',
            ]);
        });
    }
};
