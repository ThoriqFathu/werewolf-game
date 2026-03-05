<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerRole extends Model
{
    protected $fillable = [
        'player_id',
        'role_id',
        'role_encrypted',
        'assigned_at',
    ];

    protected $dates = ['assigned_at'];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
