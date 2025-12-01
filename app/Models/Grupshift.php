<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupshift extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'grup_shift';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_head',
        'id_shift',
        'id_grup',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_head');
    }

    public function shift()
    {
         return $this->belongsTo(Shift::class, 'id_shift');
    }

    public function Grup()
    {
        return $this->belongsTo(Grup::class, 'id_grup');
    }
}
