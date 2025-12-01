<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use function PHPUnit\Framework\returnArgument;

class Departemen extends Model
{
    use HasFactory;

    public $timestamps = false;
    public $table = 'departemen';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_head',
        'name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_head');
    }
}
