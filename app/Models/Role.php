<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * Get the users for the role.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the privileges for the role.
     */
    public function privileges()
    {
        return $this->hasMany(RolePrivilage::class);
    }

    /**
     * Check if the role is Super Admin
     */
    public function isSuperAdmin()
    {
        return $this->name === 'Super Admin';
    }

    /**
     * Check if the role is Admin
     */
    public function isAdmin()
    {
        return $this->name === 'Admin' || $this->name === 'Super Admin';
    }

    /**
     * Get count of users with this role
     */
    public function getUserCount()
    {
        return $this->users()->count();
    }
}
