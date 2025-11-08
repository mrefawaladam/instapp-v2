<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostMedia extends Model
{
    use HasFactory;

    protected $table = 'post_media';

    protected $fillable = [
        'post_id',
        'url',
        'media_type',
        'media_order',
    ];

    public $timestamps = false;

    protected $casts = [
        'media_order' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Get the post that owns the media
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}

