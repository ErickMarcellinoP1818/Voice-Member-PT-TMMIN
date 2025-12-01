<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lineshift extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'line_shift';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_head',
        'id_shift',
        'id_line'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_head');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'id_shift');
    }

    public function line()
    {
        return $this->belongsTo('line');
    }
}
