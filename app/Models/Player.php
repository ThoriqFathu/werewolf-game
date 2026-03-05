<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'room_id',
        'name',
        'token',
        'is_alive',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function role()
    {
        return $this->hasOne(PlayerRole::class);
    }
}
