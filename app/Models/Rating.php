<?php

namespace App\Models;

class Rating extends BaseModel
{
    protected $fillable = [
        'review_id',
        'type',
        'value',
    ];

    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}
