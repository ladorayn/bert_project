<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailNotifications extends Model
{
     

    protected $table        = 'email_notification';
    protected $primaryKey   = 'email_notification_id';
    protected $fillable     = array('email','group_module','name','type','location_id');
    public $timestamps      = false;
   
}
