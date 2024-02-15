<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignUser extends Model
{
    protected $table = 'campaign_user';
    protected $primaryKey = 'campaign_user_id';
    protected $fillable = array(
        "campaign_id",
        "username",
        "user_id",
        "status",
        "reg",
        "storyline",
        "caption",
        "file_draft",
        "feedback_draft",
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

    public function campaign()
    {
        return $this->belongsTo('App\Models\Campaign','campaign_id','campaign_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id','user_id');
    }


}
