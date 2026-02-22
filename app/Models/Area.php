<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $fillable = ['name', 'code', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function areaAdmins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'area_admin');
    }

    public function fieldMembers(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'field_member');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'customer');
    }
}
