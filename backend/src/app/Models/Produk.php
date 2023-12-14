<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "nama",
        "deskripsi",
        "satuan",
        "point",
        "stok",
        "image",
        "aktif",
        "created_by",
        "updated_by",
        "community_id",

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
