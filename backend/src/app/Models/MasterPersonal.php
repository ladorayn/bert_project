<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPersonal extends Model
{
    protected $table = 'master_personal';
    protected $primaryKey = 'id';
    protected $fillable = array(
        "personal",

    );

}
