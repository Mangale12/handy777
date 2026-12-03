<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatQuickQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'image_path',
        'sort_order',
        'is_active',
        'display_scope',
        'auto_reply_enabled',
        'auto_reply_message',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'auto_reply_enabled' => 'boolean',
    ];
}
