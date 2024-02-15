<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignAnswer extends Model
{
    protected $table = 'campaign_answer';
    protected $primaryKey = 'campaign_answer_id';
    protected $fillable = array(
        "campaign_question_id",
        "user_id",
        "campaign_id",
        "answer",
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

    public function answer()
    {
		  return $this->hasMany('App\Models\CampaignAnswer','campaign_id','campaign_id');
    }

}
