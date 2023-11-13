<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'role_id';
    protected $fillable = array('name','description',"create_by","update_by"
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

    public function permission_role()
    {
		  return $this->hasMany('App\Models\PermissionRole','role_id','role_id')->select(['role_id',
                                                                                            'permission_id',
                                                                                            'method_create',
                                                                                            'method_read',
                                                                                            'method_update',
                                                                                            'method_delete',
                                                                                            'method_upload',
                                                                                            'method_custom1',
                                                                                            'method_custom2',
                                                                                            'method_custom3',
                                                                                            'method_custom4',
                                                                                            'method_custom5']);
    }

    public function role_branch_permission()
    {
		  return $this->hasMany('App\Models\RoleBranchPermission','role_id','role_id')->select(['role_id','branch_id']);//'role_id',
    }

    public function role_truck_permission()
    {
		  return $this->hasMany('App\Models\RoleTruckPermission','role_id','role_id')->select(['role_id','master_truck_id']);
    }

    public function role_type_truck_permission()
    {
		  return $this->hasMany('App\Models\RoleTypeTruckPermission','role_id','role_id')->select(['role_id','type_truck_id']);   //'role_id',
    }

}
