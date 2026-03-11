<?php

namespace App\DTOs;

use App\Support\Money;
use Illuminate\Http\Request;

class DepositDTO
{
    public function __construct(
        public int $amount_cents,
        public ?string $description,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            amount_cents: Money::toCents($request->input('amount')),
            description: $request->input('description'),
        );
    }
}
