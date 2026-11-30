<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'auto_reply_enabled',
        'auto_reply_message',
        'sort_order',
    ];

    protected $casts = [
        'auto_reply_enabled' => 'boolean',
        'sort_order' => 'integer',
    ];
}
