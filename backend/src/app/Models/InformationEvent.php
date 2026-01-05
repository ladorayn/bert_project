<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class InformationEvent extends Model
{
    protected $table = 'information_events';
    
    protected $fillable = [
        'name',
        'description',
        'image',
        'start_date',
        'end_date',
        'link_event',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', Carbon::now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', Carbon::now())
                    ->where('end_date', '>=', Carbon::now());
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', Carbon::now());
    }

    public function scopeOrderByDate($query, $direction = 'asc')
    {
        return $query->orderBy('start_date', $direction);
    }

    // Accessors
    public function getStatusAttribute()
    {
        $now = Carbon::now();
        
        if ($this->start_date > $now) {
            return 'upcoming';
        } elseif ($this->start_date <= $now && $this->end_date >= $now) {
            return 'ongoing';
        } else {
            return 'past';
        }
    }

    public function getFormattedStartDateAttribute()
    {
        return $this->start_date ? $this->start_date->format('d M Y H:i') : null;
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->end_date ? $this->end_date->format('d M Y H:i') : null;
    }

    public function getDateRangeAttribute()
    {
        if (!$this->start_date || !$this->end_date) {
            return null;
        }

        $start = $this->start_date->format('d M Y');
        $end = $this->end_date->format('d M Y');

        if ($start === $end) {
            return $start;
        }

        return $start . ' - ' . $end;
    }

    public function getDurationInDaysAttribute()
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}