<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class ReversalDTO
{
    public function __construct(
        public ?string $reason,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            reason: $request->input('reason'),
        );
    }
}
