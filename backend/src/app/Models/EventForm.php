<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventForm extends Model
{
    protected $table = 'event_form';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "id_event",
        "id_user",
        "date",
        "image",
        "status",
        "point",
        "link_upload",
        "username",
        "created_by",
        "updated_by",
        "community_id",
        "community_base",
        "event",
        "type",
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

    public function user()
    {
		  return $this->belongsTo('App\Models\User','id_user','user_id');
    }

    public function event()
    {
		  return $this->belongsTo('App\Models\Event','id_event','id');
    }

}
