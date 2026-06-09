<?php

namespace App\Models;

use App\Traits\ClearCache;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Calculator extends BaseModel
{
    use ClearCache;

    protected $fillable = [
        'slug',
        'category_id',
        'author_id',
        'description',
        'formula_name',
        'formula',
        'settings',
        'display',
        'published',
        'published_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'display' => 'boolean',
        'published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function inputs(): HasMany
    {
        return $this->hasMany(CalculatorInput::class);
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(CalculatorOutput::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
