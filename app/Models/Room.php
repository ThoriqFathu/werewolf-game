<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'code',
        'host_id',
        'status',
        'max_players',
    ];

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function roleSettings()
    {
        return $this->hasMany(RoomRoleSetting::class);
    }
}
