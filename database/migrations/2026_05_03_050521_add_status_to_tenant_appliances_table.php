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
        Schema::table('tenant_appliances', function (Blueprint $table) {
            // Adding status as requested for your system's styling
            $table->string('status')->default('Online')->after('end_date');

            // Adding timestamps to fix the 'updated_at' and 'created_at' error
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_appliances', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropTimestamps();
        });
    }
};