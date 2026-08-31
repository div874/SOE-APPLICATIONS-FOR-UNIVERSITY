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
        Schema::table('users', function (Blueprint $table) {
            $table->string('title')->nullable()->after('name');
            $table->string('firstname')->nullable()->after('title');
            $table->string('surname')->nullable()->after('firstname');
            $table->date('dob')->nullable()->after('surname');
            $table->string('sex')->nullable()->after('dob');
            $table->string('mobile')->nullable()->after('sex');
            $table->string('house_no')->nullable()->after('mobile');
            $table->string('street')->nullable()->after('house_no');
            $table->string('town_city')->nullable()->after('street');
            $table->string('post_code')->nullable()->after('town_city');
            $table->string('country')->nullable()->after('post_code');
            $table->string('nationality')->nullable()->after('country');
            $table->string('country_birth')->nullable()->after('nationality');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'title', 'firstname', 'surname', 'dob', 'sex', 'mobile',
                'house_no', 'street', 'town_city', 'post_code', 'country',
                'nationality', 'country_birth'
            ]);
        });
    }
};
