<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Voice extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'voice';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_user',
        'id_category',
        'issue',
        'idea',
        'schedule',
        'pic',
        'progress',
        'gambar',
        'reward',
        'score',
        'created_at',
        'gambarAfter',
        'pos',
        'line',
        'donesch',
        'jenis',
	'response'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'schedule' => 'date',
    ];

    // Relationships with optimized field selection
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user')->select(['id', 'name', 'divisi', 'departemen', 'seksi', 'grp', 'line']);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category')->select(['id', 'name', 'status']);
    }

    // Accessors
    public function getFormattedCreatedAtAttribute()
    {
        return $this->formatDate($this->created_at, 'd M Y');
    }

    public function getFormattedScheduleAttribute()
    {
        return $this->formatDate($this->schedule, 'd M Y');
    }

    // Status helpers
    public function getStatusAttribute()
    {
        return match ($this->progress) {
            1 => 'Open',
            2 => 'In Progress',
            3 => 'Done',
            4 => 'Closed',
            default => 'Unknown'
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->progress) {
            1 => 'danger',
            2 => 'danger',
            3 => 'warning',
            4 => 'success',
            default => 'info'
        };
    }

    public function getBadgeClassAttribute()
    {
        return match ($this->progress) {
            1, 2 => 'danger',
            3 => 'warning',
            4 => 'success',
            default => 'secondary'
        };
    }

    public function getProgressLabelAttribute()
    {
        return match ($this->progress) {
            1, 2 => 'Issue',
            3 => 'Follow Up',
            4 => 'Closed',
            default => 'Unknown'
        };
    }

    // Scopes for filtering
    public function scopeByProgress($query, $progress)
    {
        if (is_array($progress)) {
            return $query->whereIn('progress', $progress);
        }
        return $query->where('progress', $progress);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('id_user', $userId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('id_category', $categoryId);
    }

    public function scopeIssue($query)
    {
        return $query->whereIn('progress', [1, 2]);
    }

    public function scopeFollowup($query)
    {
        return $query->where('progress', 3);
    }

    public function scopeClosed($query)
    {
        return $query->where('progress', 4);
    }

    /**
     * Scope query to filter based on user permissions
     * Admin users see all records, regular users see only their own
     */
    public function scopeVisibleToUser($query, $user = null)
    {
        $user = $user ?: Auth::user();

        if (!($user->isAdmin() || $user->isSuperAdmin())) {
            return $query->where('id_user', $user->id);
        }

        return $query;
    }

    // Helper method to format dates safely
    private function formatDate($date, $format)
    {
        try {
            if (!$date) return 'N/A';

            $carbonDate = $date instanceof Carbon
                ? $date
                : Carbon::parse($date);

            return $carbonDate->format($format);
        } catch (\Exception $e) {
            return $date ? (string)$date : 'N/A';
        }
    }
}
