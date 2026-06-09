<?php

namespace App\Models;

class SecurityLog extends BaseModel
{
    protected $fillable = [
        'user_id',
        'event',
        'details',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
