<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = 'logs';
    
    protected $fillable = [
        'instance',
        'channel',
        'message',
        'level',
        'ip',
        'user_agent',
        'url',
        'context',
        'extra'
    ];

    protected $casts = [
        'context' => 'string',
        'extra' => 'string',
        'level' => 'integer'
    ];
}