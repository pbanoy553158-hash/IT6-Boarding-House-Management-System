<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TENANTS TABLE
        Schema::create('tenants', function (Blueprint $table) {
            $table->id('tenant_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('contact_number');
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_number')->nullable();
            $table->date('date_registered')->default(DB::raw('CURRENT_DATE'));
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. ROOMS TABLE
        Schema::create('rooms', function (Blueprint $table) {
            $table->id('room_id');
            $table->string('room_number')->unique();
            $table->string('room_type'); 
            $table->integer('capacity')->default(1); 
            $table->decimal('price_per_month', 10, 2);
            $table->string('status')->default('Available'); 
            $table->timestamps();
        });

        // 3. APPLIANCES TABLE (Catalog)
        Schema::create('appliances', function (Blueprint $table) {
            $table->id('appliance_id');
            $table->string('item_name', 50);
            $table->decimal('monthly_fee', 10, 2);
            $table->timestamps();
        });

        // 4. STAY RECORDS TABLE
        Schema::create('stayrecords', function (Blueprint $table) {
            $table->id('stay_id'); 
            $table->foreignId('room_id')->constrained('rooms', 'room_id')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->date('move_in_date');
            $table->date('move_out_date')->nullable();
            $table->timestamps();
        });

        // 5. PAYMENTS TABLE
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('stay_id')->nullable()->constrained('stayrecords', 'stay_id')->onDelete('set null');
            $table->decimal('amount_paid', 10, 2);
            $table->string('payment_type'); 
            $table->date('payment_date');
            $table->timestamps();
        });

        // 6. TENANT APPLIANCES PIVOT (Flat Table Logic)
        Schema::create('tenant_appliances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('appliance_id')->constrained('appliances', 'appliance_id')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            
            /** 
             * CRITICAL FIX: Added monthly_fee here.
             * We store it here to "lock in" the price for that tenant at the time of assignment.
             */
            $table->decimal('monthly_fee', 10, 2)->default(0.00); 
            
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        // 7. MAINTENANCE REQUESTS TABLE
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms', 'room_id')->onDelete('cascade');
            $table->text('description');
            $table->date('request_date');
            $table->string('status')->default('Pending'); 
            $table->timestamps();
        });

        // 8. CREATE VIEWS
        $this->createViews();
    }

    /**
     * Helper to handle View logic separately for cleaner code.
     */
    private function createViews(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_room_utilization");
        DB::statement("DROP VIEW IF EXISTS view_revenue_report");
        DB::statement("DROP VIEW IF EXISTS view_unpaid_tenants");

        DB::statement("
            CREATE VIEW view_room_utilization AS
            SELECT 
                r.room_id, r.room_number, r.room_type, r.capacity,
                r.status AS room_status, t.tenant_id, t.first_name, t.last_name, s.move_in_date
            FROM rooms r
            LEFT JOIN stayrecords s ON r.room_id = s.room_id AND s.move_out_date IS NULL
            LEFT JOIN tenants t ON s.tenant_id = t.tenant_id
        ");

        DB::statement("
            CREATE VIEW view_revenue_report AS
            SELECT 
                p.payment_id, p.amount_paid, p.payment_date, p.payment_type,
                t.first_name, t.last_name
            FROM payments p
            JOIN tenants t ON p.tenant_id = t.tenant_id
        ");

        DB::statement("
            CREATE VIEW view_unpaid_tenants AS
            SELECT 
                t.tenant_id, t.first_name, t.last_name, r.room_number, r.price_per_month,
                'Unpaid' AS status
            FROM tenants t
            JOIN stayrecords s ON t.tenant_id = s.tenant_id AND s.move_out_date IS NULL
            JOIN rooms r ON s.room_id = r.room_id
            WHERE t.tenant_id NOT IN (
                SELECT tenant_id FROM payments 
                WHERE MONTH(payment_date) = MONTH(CURRENT_DATE) 
                AND YEAR(payment_date) = YEAR(CURRENT_DATE)
            )
        ");

        DB::statement("
            CREATE VIEW view_tenant_billing AS
            SELECT 
                t.tenant_id, 
                t.first_name, 
                t.last_name,
                r.price_per_month AS room_rent,
                COALESCE(SUM(a.monthly_fee), 0) AS appliance_fees,
                (r.price_per_month + COALESCE(SUM(a.monthly_fee), 0)) AS total_monthly_due
            FROM tenants t
            JOIN stayrecords s ON t.tenant_id = s.tenant_id AND s.move_out_date IS NULL
            JOIN rooms r ON s.room_id = r.room_id
            LEFT JOIN tenant_appliances ta ON t.tenant_id = ta.tenant_id AND ta.end_date IS NULL
            LEFT JOIN appliances a ON ta.appliance_id = a.appliance_id
            GROUP BY t.tenant_id, t.first_name, t.last_name, r.price_per_month
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_unpaid_tenants");
        DB::statement("DROP VIEW IF EXISTS view_revenue_report");
        DB::statement("DROP VIEW IF EXISTS view_room_utilization");
        
        Schema::dropIfExists('maintenance_requests');
        Schema::dropIfExists('tenant_appliances');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('stayrecords');
        Schema::dropIfExists('appliances');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('tenants');
    }
};