<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'image_path',
        'auto_reply_enabled',
        'auto_reply_message',
        'sort_order',
        'show_as_quick',
        'display_scope',
    ];

    protected $casts = [
        'auto_reply_enabled' => 'boolean',
        'sort_order' => 'integer',
        'show_as_quick' => 'boolean',
    ];
}
