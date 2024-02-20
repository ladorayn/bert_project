<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaerahKota extends Model
{
    protected $table = 'daerah_kota';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "parent",
        "kode",
        "nama",
        "bawah",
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
