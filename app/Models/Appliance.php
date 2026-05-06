<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Appliance extends Model
{
    public $timestamps = false;

    protected $table = 'appliances'; 
    protected $primaryKey = 'appliance_id';
    
    protected $fillable = ['item_name', 'monthly_fee'];

    /**
     * Relationship: Appliances belong to many Tenants.
     */
    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class, 'tenant_appliances', 'appliance_id', 'tenant_id')
                    ->withPivot('quantity', 'monthly_fee', 'start_date', 'status');
    }
}