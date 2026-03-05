<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    public function playerRoles()
    {
        return $this->hasMany(\App\Models\PlayerRole::class);
    }
}
