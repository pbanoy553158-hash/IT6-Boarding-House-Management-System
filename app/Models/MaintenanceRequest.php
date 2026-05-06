<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    // FIX: Disable timestamps
    public $timestamps = false;

    protected $primaryKey = 'request_id';
    
    protected $fillable = [
        'tenant_id',
        'room_id',
        'description',
        'request_date',
        'status'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}