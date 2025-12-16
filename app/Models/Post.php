<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
        'image',
        'repost_from',
        'is_deleted',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    /* ================= RELATIONS ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function postLikes()
    {
        return $this->hasMany(PostLike::class);
    }

    public function postComments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function postBookmarks()
    {
        return $this->hasMany(PostBookmark::class);
    }

    public function postReports()
    {
        return $this->hasMany(PostReport::class);
    }

    // Repost
    public function originalPost()
    {
        return $this->belongsTo(Post::class, 'repost_from');
    }

    public function reposts()
    {
        return $this->hasMany(Post::class, 'repost_from');
    }
}
