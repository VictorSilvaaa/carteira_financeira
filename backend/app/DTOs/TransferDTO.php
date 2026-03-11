<?php

namespace App\DTOs;

use App\Support\Money;
use Illuminate\Http\Request;

class TransferDTO
{
    public function __construct(
        public string $recipient_email,
        public int $amount_cents,
        public ?string $description,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            recipient_email: $request->input('recipient_email'),
            amount_cents: Money::toCents($request->input('amount')),
            description: $request->input('description'),
        );
    }
}
