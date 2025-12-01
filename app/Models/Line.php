<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    use HasFactory;
    public $timestamp = false;
    public $table = 'line';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_section',
        'nama',
    ];

    public function section()
    {
        return $this->belongsTo('section');
    }
}
