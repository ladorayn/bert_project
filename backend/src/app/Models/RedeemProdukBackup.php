<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedeemProdukBackup extends Model
{
    protected $table = 'redeem_produk_backup';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "username",
        "user_id",
        "produk_id",
        "produk",
        "point",
        "stok",
        "tanggal",
        "status",

        "nama_lengkap",
        "wa",
        "alamat_lengkap",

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

    public function user()
    {
		  return $this->belongsTo('App\Models\User','user_id','user_id');
    }


}
