<?php

namespace App\Models;

class Referral extends BaseModel
{
    protected $fillable = [
        'user_id',
        'referrer_id',
        'code',
        'reward_amount',
        'status',
        'used_at',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:4',
        'used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }
}
