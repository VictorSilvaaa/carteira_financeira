<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    public const TYPE_DEPOSIT = 'deposit';
    public const TYPE_TRANSFER = 'transfer';
    public const TYPE_REVERSAL = 'reversal';

    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REVERSED = 'reversed';

    protected $fillable = [
        'type',
        'status',
        'amount_cents',
        'from_user_id',
        'to_user_id',
        'reversal_of_transaction_id',
        'reversal_transaction_id',
        'description',
        'reversed_at',
    ];

    protected $casts = [
        'amount_cents' => 'integer',
        'reversed_at' => 'datetime',
    ];

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function reversalOf()
    {
        return $this->belongsTo(Transaction::class, 'reversal_of_transaction_id');
    }

    public function reversalTransaction()
    {
        return $this->belongsTo(Transaction::class, 'reversal_transaction_id');
    }
}
