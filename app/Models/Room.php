<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    /**
     * Disable automatic timestamps since the columns were removed from the SQL table.
     */
    public $timestamps = false;

    /**
     * Explicitly set the primary key.
     */
    protected $primaryKey = 'room_id';

    /**
     * The table associated with the model.
     */
    protected $table = 'rooms';

    /**
     * Attributes that are mass assignable.
     */
    protected $fillable = [
        'room_number',
        'room_type',
        'capacity', 
        'price_per_month',
        'status'
    ];

    /**
     * The accessors to append to the model's array form.
     * This ensures $room->is_full is always calculated.
     */
    protected $appends = ['active_tenants_count', 'is_full'];

    // --- RELATIONSHIPS ---

    /**
     * Relationship for all stay records (History + Current).
     * This inherits the correct table name from the StayRecord model.
     */
    public function stayRecords(): HasMany
    {
        return $this->hasMany(StayRecord::class, 'room_id', 'room_id');
    }

    /**
     * Relationship for CURRENT active tenants only.
     * Filter: move_out_date must be NULL.
     */
    public function activeTenants(): HasMany
    {
        return $this->hasMany(StayRecord::class, 'room_id', 'room_id')
                    ->whereNull('move_out_date');
    }

    /**
     * Relationship for maintenance tracking.
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class, 'room_id', 'room_id');
    }

    // --- ACCESSORS ---

    /**
     * Accessor: $room->active_tenants_count
     * Returns the real-time count of people currently in the room.
     */
    public function getActiveTenantsCountAttribute(): int
    {
        return $this->activeTenants()->count();
    }

    /**
     * Accessor: $room->is_full
     * Determines if the room is full based on current occupancy vs capacity.
     */
    public function getIsFullAttribute(): bool
    {
        // Safety check: if capacity is not set or 0, treat as full
        if ($this->capacity <= 0) {
            return true;
        }

        return $this->getActiveTenantsCountAttribute() >= $this->capacity;
    }
}