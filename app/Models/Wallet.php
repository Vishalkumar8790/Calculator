<?php

namespace App\Models;

class Wallet extends BaseModel
{
    protected $fillable = [
        'user_id',
        'balance',
        'currency',
        'status',
        'locked',
    ];

    protected $casts = [
        'balance' => 'decimal:4',
        'locked' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
