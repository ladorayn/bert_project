<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointersOfMonth extends Model
{
    protected $table = 'pointers_of_month';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'custom_image',
        'month_year',
        'description',
        'user_points',
        'user_name',
        'user_email',
        'user_image',
        'is_active',
        'created_by',
        'updated_by'
    ];
    public $timestamps = true;

    public function getCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->attributes['created_at'])
          ->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->attributes['updated_at'])
           ->format('Y-m-d H:i:s');
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Get the display image (custom image if available, otherwise user profile image)
    public function getDisplayImageAttribute()
    {
        if ($this->custom_image) {
            return $this->custom_image;
        }
        
        return $this->user ? $this->user->image : null;
    }

    // Get formatted month year for display
    public function getFormattedMonthYearAttribute()
    {
        $date = \Carbon\Carbon::createFromFormat('Y-m', $this->month_year);
        return $date->format('F Y'); // e.g., "January 2024"
    }
}