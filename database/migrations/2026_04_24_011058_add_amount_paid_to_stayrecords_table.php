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
        Schema::table('stayrecords', function (Blueprint $table) {
            // Add the amount_paid column to store the room rent/price
            // decimal(10,2) is standard for currency (e.g., 99999999.99)
            $table->decimal('amount_paid', 10, 2)->after('room_id')->default(0.00);
            
            // Ensure move_in_date exists (if it doesn't already)
            if (!Schema::hasColumn('stayrecords', 'move_in_date')) {
                $table->date('move_in_date')->after('amount_paid')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('stayrecords', function (Blueprint $table) {
            // Rollback the changes if needed
            $table->dropColumn(['amount_paid']);
        });
    }
};
