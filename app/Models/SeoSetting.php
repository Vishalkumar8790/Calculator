<?php

namespace App\Models;

class SeoSetting extends BaseModel
{
    protected $fillable = [
        'entity_type',
        'entity_id',
        'title',
        'description',
        'keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'schema',
    ];

    protected $casts = [
        'schema' => 'array',
    ];
}
