<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomRoleSetting extends Model
{
    protected $fillable = [
        'room_id',
        'role_id',
        'quantity',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
