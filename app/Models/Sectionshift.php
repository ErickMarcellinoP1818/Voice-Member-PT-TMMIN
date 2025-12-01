<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sectionshift extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'section_shift';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_shift',
        'id_head',
        'id_section',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'id_shift');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_head');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'id_head');
    }

}
