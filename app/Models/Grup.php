<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grup extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'grup';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_line',
        'nama',
    ];

    public function line()
    {
        return $this->belongsTo(Line::class, 'id_line');
    }
}
