<?php

namespace App\Models;

class CalculatorOutput extends BaseModel
{
    protected $fillable = [
        'calculator_id',
        'name',
        'label',
        'formula',
        'unit',
        'description',
        'order_index',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }
}
