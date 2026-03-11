<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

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
        'type' => TransactionType::class,
        'status' => TransactionStatus::class,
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
