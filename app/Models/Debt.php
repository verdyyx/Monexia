<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'counterparty_name',
        'title',
        'total_amount',
        'paid_amount',
        'start_date',
        'due_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'start_date' => 'date',
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }

    public function progressPercent(): float
    {
        if ((float) $this->total_amount <= 0) {
            return 0;
        }

        return min(100, round(((float) $this->paid_amount / (float) $this->total_amount) * 100, 1));
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'unpaid' => 'Belum Lunas',
            'partial' => 'Dicicil',
            'paid' => 'Lunas',
            default => ucfirst($this->status),
        };
    }
}
