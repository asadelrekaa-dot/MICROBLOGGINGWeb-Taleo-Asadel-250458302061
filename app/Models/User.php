<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasProfilePhoto, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    /* ================= RELATIONS ================= */

    public function posts()
    {
        return $this->hasMany(Post::class);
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
        return $this->hasMany(PostReport::class, 'reported_by');
    }

    /**
     * Users yang di-follow oleh user ini (Following)
     * Relasi: user_id -> followed_user_id
     */
    public function following()
    {
        return $this->hasMany(FollowedUser::class, 'user_id');
    }

    /**
     * Users yang follow user ini (Followers)
     * Relasi: followed_user_id -> user_id
     */
    public function followers()
    {
        return $this->hasMany(FollowedUser::class, 'followed_user_id');
    }

    /**
     * Get detail users yang di-follow oleh user ini
     * (Data lengkap user yang aku follow)
     */
    public function followingUsers()
    {
        return $this->belongsToMany(
            User::class,
            'followed_users',
            'user_id',
            'followed_user_id'
        )->withTimestamps();
    }

    /**
     * Get detail users yang follow user ini
     * (Data lengkap user yang follow aku)
     */
    public function followerUsers()
    {
        return $this->belongsToMany(
            User::class,
            'followed_users',
            'followed_user_id',
            'user_id'
        )->withTimestamps();
    }

    /* ================= HELPERS ================= */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check apakah user ini sedang follow user lain
     */
    public function isFollowing($userId): bool
    {
        return $this->following()
            ->where('followed_user_id', $userId)
            ->exists();
    }

    /**
     * Check apakah user ini di-follow oleh user lain
     */
    public function isFollowedBy($userId): bool
    {
        return $this->followers()
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Get jumlah user yang di-follow
     */
    public function followingCount(): int
    {
        return $this->following()->count();
    }

    /**
     * Get jumlah followers
     */
    public function followersCount(): int
    {
        return $this->followers()->count();
    }
}