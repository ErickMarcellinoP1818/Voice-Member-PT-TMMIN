<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Remove or comment out the HasApiTokens import
// use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // Remove HasApiTokens from the use statement
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'noreg',
        'password',
        'role_id',
        'departemen',
        'divisi',
        'jabatan',
        'seksi',
        'grp',
        'shift',
        'line',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

    /**
     * Check if user is a super admin
     */
    public function isSuperAdmin()
    {
        return $this->hasRole('Super Admin');
    }

    /**
     * Check if user is an admin (includes Super Admin)
     */
    public function isAdmin()
    {
        return $this->hasRole('Admin') || $this->hasRole('Super Admin');
    }

    /**
     * Scope a query to filter users by role
     */
    public function scopeByRole($query, $roleId)
    {
        if ($roleId) {
            return $query->where('role_id', $roleId);
        }
        return $query;
    }

    /**
     * Scope a query to filter users by department
     */
    public function scopeByDepartment($query, $department)
    {
        if ($department) {
            return $query->where('departemen', $department);
        }
        return $query;
    }

    /**
     * Scope a query to filter users by division
     */
    public function scopeByDivision($query, $division)
    {
        if ($division) {
            return $query->where('divisi', $division);
        }
        return $query;
    }

    /**
     * Scope a query to search users by name, email or noreg
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('noreg', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    public function relasi()
    {
        return $this->belongsTo(User::class, 'id_boss');
    }

    /**
     * Get the voice records associated with the user.
     */
    public function voices()
    {
        return $this->hasMany(Voice::class, 'id_user', 'id');
    }

    /**
     * Check if user has any admin access (admin or super admin)
     *
     * @return bool
     */
    public function hasAdminAccess()
    {
        return $this->isAdmin() || $this->isSuperAdmin();
    }

    public function totalIde($month_year = null)
    {
        $query = $this->voices();
        
        if ($month_year) {
            $query->whereYear('created_at', '=', substr($month_year, 0, 4))
                ->whereMonth('created_at', '=', substr($month_year, 5, 2));
        }
        
        return $query->count();
    }
}
