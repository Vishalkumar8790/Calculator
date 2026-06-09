<?php

namespace App\Models;

class ApiKey extends BaseModel
{
    protected $fillable = [
        'user_id',
        'name',
        'key',
        'description',
        'status',
        'scopes',
    ];

    protected $casts = [
        'scopes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
