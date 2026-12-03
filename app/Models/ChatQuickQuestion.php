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
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
