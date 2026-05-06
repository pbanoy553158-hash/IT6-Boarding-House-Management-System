<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantAppliance extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'tenant_appliances';

    /**
     * Indicates if the model should be timestamped.
     * Set to false because the table does not have created_at and updated_at columns.
     * 
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     * 
     * @var array
     */
    protected $fillable = [
        'tenant_id',
        'appliance_id',
        'quantity',
        'monthly_fee', 
        'start_date',
        'end_date',
        'status'
    ];

    /**
     * Indicates if the IDs are auto-incrementing.
     * 
     * @var bool
     */
    public $incrementing = true;

    /**
     * Relationship: Get the tenant associated with this appliance assignment.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Relationship: Get the appliance type from the master catalog.
     */
    public function appliance()
    {
        return $this->belongsTo(Appliance::class, 'appliance_id');
    }
}