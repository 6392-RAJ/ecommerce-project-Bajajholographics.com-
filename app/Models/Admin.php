<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public $timestamps = false;

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'admin_roles',
            'admin_id',
            'role_id'
        );
    }

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'admin_permissions',
            'admin_id',
            'permission_id'
        );
    }

    public function hasRole($role)
    {
        return $this->roles()
            ->where('name', $role)
            ->exists();
    }

    public function hasPermission($permission)
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->permissions()
            ->where('name', $permission)
            ->exists();
    }
}
