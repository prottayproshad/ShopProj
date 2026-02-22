<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'area_id',
        'assigned_admin_id',
        'address',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public const ROLES = [
        'super_admin' => 'Super Admin',
        'area_admin' => 'Area Admin',
        'field_member' => 'Field Member',
        'customer' => 'Customer',
        'delivery_staff' => 'Delivery Staff',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function fieldMembers()
    {
        return $this->hasMany(User::class, 'assigned_admin_id');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function ordersAsCustomer()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function ordersAsFieldMember()
    {
        return $this->hasMany(Order::class, 'field_member_id');
    }

    public function deliveries()
    {
        return $this->hasMany(Order::class, 'assigned_delivery_id');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, 'customer_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAreaAdmin(): bool
    {
        return $this->role === 'area_admin';
    }

    public function isFieldMember(): bool
    {
        return $this->role === 'field_member';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isDeliveryStaff(): bool
    {
        return $this->role === 'delivery_staff';
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($this->role, $roles, true);
    }
}
