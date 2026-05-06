<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StayRecord extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'stayrecords';
    
    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'stay_id';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'tenant_id',
        'room_id',
        'move_in_date',  
        'move_out_date',
        'amount_paid',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'move_in_date' => 'date',
        'move_out_date' => 'date',
        'amount_paid' => 'decimal:2',
    ];

    /**
     * Auto-Sync Logic: Move-out equals Inactive.
     * This "Observer" logic ensures data integrity at the database level.
     */
    protected static function boot()
    {
        parent::boot();

        // When a stay record is updated or created
        static::saved(function ($stay) {
            if ($stay->tenant) {
                // Logic: If move_out_date is set, is_active = 0. Otherwise, is_active = 1.
                $newStatus = $stay->move_out_date ? 0 : 1;
                
                // Only update if the status actually needs to change to prevent infinite loops
                if ($stay->tenant->is_active != $newStatus) {
                    $stay->tenant->update(['is_active' => $newStatus]);
                }
            }
        });
    }

    /**
     * Relationship: A StayRecord belongs to one Tenant.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'tenant_id');
    }

    /**
     * Relationship: A StayRecord belongs to one Room.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id', 'room_id');
    }
}