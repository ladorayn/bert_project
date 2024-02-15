<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignQuestion extends Model
{
    protected $table = 'campaign_question';
    protected $primaryKey = 'campaign_question_id';
    protected $fillable = array(
        "campaign_id",
        "question",
        "tipe",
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

}
