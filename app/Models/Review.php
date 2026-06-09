<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'reviewable_id',
        'reviewable_type',
        'user_id',
        'rating',
        'title',
        'body',
        'status',
        'verified',
        'reply_to',
    ];

    protected $casts = [
        'status' => 'boolean',
        'verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'reply_to');
    }
}
