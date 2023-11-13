<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Model
{
    protected $table = 'permission_role';
    protected $primaryKey = 'permission_role_id';
    protected $fillable = array(
        'permission_id','role_id',
        'method_create',
        'method_read',
        'method_update',
        'method_delete',
        'method_upload',
        'method_custom1',
        'method_custom2',
        'method_custom3',
        'method_custom4',
        'method_custom5',
        "create_by",
        "update_by",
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

    public function role()
    {
		  return $this->belongsTo('App\Models\Roles','role_id','role_id');
    }

    public function permission()
    {
		  return $this->belongsTo('App\Models\Permission','permission_id','permission_id');
    }

}
