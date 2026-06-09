<?php

namespace App\Models;

class CalculatorInput extends BaseModel
{
    protected $fillable = [
        'calculator_id',
        'name',
        'label',
        'type',
        'placeholder',
        'options',
        'validation_rules',
        'order_index',
        'required',
        'meta',
    ];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
        'meta' => 'array',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
