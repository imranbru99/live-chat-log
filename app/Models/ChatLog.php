<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    protected $table = 'chat_logs';

    protected $fillable = ['summary', 'agent', 'on_date', 'resolved'];

    protected $casts = ['on_date' => 'date', 'resolved' => 'boolean'];
}
