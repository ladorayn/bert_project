<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignTypeProject extends Model
{
    protected $table = 'campaign_type_project';
    protected $primaryKey = 'campaign_type_project_id';
    protected $fillable = array(
        "type_project",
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
