<?php

namespace App\Models;


use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Lumen\Auth\Authorizable;

class User extends Model implements AuthenticatableContract, AuthorizableContract ,JWTSubject
{
    use Authenticatable, Authorizable, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $fillable = [
        'name',
        'email','status',
        'username','role_id',"address",
        "wa_group","image","phone","community_id",
        "status_redeem","last_redeem",
        "last_redeem_date","created_by",
        "updated_by,reset_at,reset_by",
        "jenis_kelamin",
        "hijab",
        "tanggal_lahir",
        "tanggal_lahir_anak_pertama",
        "tanggal_lahir_anak_kedua",
        "tanggal_lahir_anak_ketiga",
        "tanggal_lahir_anak_keempat",
        "area_domisili",
        "provinsi",
        "kota",
        "kecamatan",
        "kode_pos",
        "alamat",
        "personal",
        "skintype",
        "username_instagram",
        "profile_instagram",
        "followers_instagram",
        "engagement_rate_instagram",
        "username_tiktok",
        "profile_tiktok",
        "followers_tiktok",
        "engagement_rate_tiktok",
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password','remember_token','token','user_agent'
    ];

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

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }


    public function community()
    {
		  return $this->belongsTo('App\Models\Community','community_id','id');
    }


    public function role()
    {
        return $this->belongsTo('App\Models\Roles', 'role_id','role_id')->select(['role_id','name']);
    }

    public function permision_role()
    {
        return $this->hasMany('App\Models\PermissionRole', 'role_id','role_id');
    }

    public function campaign()
    {
        return $this->hasMany('App\Models\CampaignUser', 'user_id','user_id');
    }


}
