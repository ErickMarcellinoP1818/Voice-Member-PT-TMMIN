<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePrivilage extends Model
{
    use HasFactory;

    protected $table = 'role_privileges';

    protected $fillable = [
        'role_id',
        'module',
        'permission'
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
