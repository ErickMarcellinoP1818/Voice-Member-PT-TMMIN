<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories'; // Ensure the table name is correct

    protected $fillable = [
        'name',
        'status',
        // Add any other fillable attributes
    ];

    // Define relationships
    public function voices()
    {
        return $this->hasMany(Voice::class, 'id_category');
    }

    public function isActive()
    {
        return $this->status === 'aktif';
    }

    // Helper for getting active categories - reduces controller code
    public static function getActive()
    {
        return static::where('status', 'aktif')->orderBy('name')->get();
    }

    // Get voice counts by status for this category
    public function getVoiceCounts($userId = null)
    {
        $query = $this->voices();

        if ($userId) {
            $query->where('id_user', $userId);
        }

        return [
            'issue' => $query->whereIn('progress', [1, 2])->count(),
            'followup' => $query->where('progress', 3)->count(),
            'closed' => $query->where('progress', 4)->count(),
            'total' => $query->count()
        ];
    }

    /**
     * Get a formatted status name
     */
    public function getStatusNameAttribute()
    {
        return $this->status === 'aktif' ? 'Active' : 'Inactive';
    }

    /**
     * Get a status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        $class = $this->status === 'aktif' ? 'success' : 'danger';
        return '<span class="badge bg-' . $class . '">' . $this->status_name . '</span>';
    }

    /**
     * Get a display-ready icon
     */
    public function getIconHtmlAttribute()
    {
        if (!$this->icon) {
            return '<i class="fas fa-folder"></i>';
        }

        return '<i class="fas ' . $this->icon . '"></i>';
    }
}
