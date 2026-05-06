<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenant extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'tenant_id';
    protected $table = 'tenants';

    protected $fillable = [
        'first_name', 
        'last_name', 
        'email', 
        'address', 
        'contact_number', 
        'emergency_contact', 
        'emergency_number', 
        'date_registered', 
        'is_active'
    ];

    protected $appends = ['full_name', 'total_monthly_bill'];

    /**
     * Relationship to StayRecords
     */
    public function stayRecords(): HasMany
    {
        return $this->hasMany(StayRecord::class, 'tenant_id', 'tenant_id');
    }

    /**
     * Helper for the current active stay
     */
    public function currentStay(): HasOne
    {
        return $this->hasOne(StayRecord::class, 'tenant_id', 'tenant_id')
                    ->whereNull('move_out_date');
    }

    public function stay(): HasOne 
    {
        return $this->currentStay();
    }

    /**
     * FIX: Added this relationship to resolve the RelationNotFoundException.
     * This connects the Tenant directly to the junction table records.
     */
    public function tenantAppliances(): HasMany
    {
        return $this->hasMany(TenantAppliance::class, 'tenant_id', 'tenant_id');
    }

    /**
     * Direct relationship to Appliance catalog items via the junction table.
     */
    public function appliances(): BelongsToMany
    {
        return $this->belongsToMany(
            Appliance::class, 
            'tenant_appliances', 
            'tenant_id', 
            'appliance_id'
        )
        ->withPivot('id', 'quantity', 'start_date', 'end_date'); 
    }

    /**
     * Accessors
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getTotalMonthlyBillAttribute(): float
    {
        $roomPrice = $this->stay ? (float) ($this->stay->amount_paid ?? 0) : 0;
        
        $applianceTotal = $this->appliances->sum(function($appliance) {
            $fee = (float) ($appliance->monthly_fee ?? 0);
            $qty = (int) ($appliance->pivot->quantity ?? 1);
            return $fee * $qty;
        });

        return $roomPrice + $applianceTotal;
    }
}