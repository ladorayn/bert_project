<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaign';
    protected $primaryKey = 'campaign_id';
    protected $fillable = array(
        "logo_brand",
        "name",
        "status",
        "category",
        "tipe_project",
        "kuota",
        "start_reg",
        "end_reg",
        "description",
        "kriteria",
        "benefit_fee",
        "benefit_point",
        "sow_campaign",
        "whatsapp_group",
        "product_knowledge",
        "is_storyline",
        "platform",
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

    public function question()
    {
		  return $this->hasMany('App\Models\CampaignQuestion','campaign_id','campaign_id');
    }

    public function user()
    {
        return $this->hasMany('App\Models\CampaignUser','campaign_id','campaign_id');
    }

    public function answer()
    {
        return $this->hasMany('App\Models\CampaignAnswer','campaign_id','campaign_id');
    }

}
