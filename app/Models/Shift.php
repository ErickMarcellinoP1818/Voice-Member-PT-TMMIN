<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'shift';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
    ];
    
}
