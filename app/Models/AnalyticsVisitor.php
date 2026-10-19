<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalyticsVisitor extends Model
{
    use HasFactory;

    protected $table = 'analytics_visitors';

    protected $fillable = [
        'ip_address',
        'browser',
        'device_type',
        'page_url',
        'referrer_url',
        'visit_date',
        'is_unique_for_day',
        'user_agent',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'is_unique_for_day' => 'boolean',
    ];

    /**
     * Scope for unique visitors only
     */
    public function scopeUnique($query)
    {
        return $query->where('is_unique_for_day', true);
    }

    /**
     * Scope for visits today
     */
    public function scopeToday($query)
    {
        return $query->where('visit_date', now()->toDateString());
    }

    /**
     * Scope for a date range
     */
    public function scopeDateRange($query, $from, $to)
    {
        if ($from && $to) {
            return $query->whereBetween('visit_date', [$from, $to]);
        } elseif ($from) {
            return $query->where('visit_date', '>=', $from);
        } elseif ($to) {
            return $query->where('visit_date', '<=', $to);
        }
        return $query;
    }
}
