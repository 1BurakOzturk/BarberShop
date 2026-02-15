<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'amount',
        'occurred_at',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'occurred_at' => 'date',
        ];
    }

    /**
     * Common expense categories.
     */
    public static function categories(): array
    {
        return ['rent', 'supplies', 'utilities', 'salary', 'equipment', 'marketing', 'other'];
    }
}
