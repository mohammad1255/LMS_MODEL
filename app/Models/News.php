<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'title',
        'body',
        'images',
        'audience_type',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function reactions()
    {
        return $this->hasMany(NewsReaction::class);
    }

    public function userReaction(?User $user): ?string
    {
        if (! $user) {
            return null;
        }

        return $this->reactions()
            ->where('user_id', $user->id)
            ->value('reaction_type');
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->where('audience_type', 'global');
        }

        if ($user->hasRole('super_admin')) {
            return $query;
        }

        $departmentId = $user->profile?->department_id;

        return $query->where(function ($query) use ($departmentId) {
            $query->where('audience_type', 'global')
                ->orWhere(function ($query) use ($departmentId) {
                    $query->where('audience_type', 'department_only')
                        ->where('department_id', $departmentId);
                })
                ->orWhere(function ($query) use ($departmentId) {
                    $query->where('audience_type', 'department_only')
                        ->whereHas('user.profile', function ($q) use ($departmentId) {
                            $q->where('department_id', $departmentId);
                        });
                });
        });
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    protected static function booted()
    {
        static::creating(function ($news) {
            if (auth()->check()) {
                $news->user_id ??= auth()->id();

                if (empty($news->department_id)) {
                    $news->department_id = auth()->user()?->profile?->department_id;
                }
            }
        });
    }
}