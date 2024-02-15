<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolderDrive extends Model
{
    protected $table = 'folder_drive';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "folder_id",
        "nama_folder"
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
