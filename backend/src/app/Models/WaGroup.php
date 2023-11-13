<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaGroup extends Model
{
    protected $table = 'wa_group';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "nama",
        "community_id",
        "created_by",
        "updated_by",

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


}
