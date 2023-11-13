<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "name",
        "point",
        "start_date",
        "end_date",
        "id_type",
        "created_by",
        "updated_by",
        "community_id",
    );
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

    public function community()
    {
		  return $this->belongsTo('App\Models\Community','community_id','id');
    }

    public function type()
    {
		  return $this->belongsTo('App\Models\EventType','id_type','id');
    }

}
