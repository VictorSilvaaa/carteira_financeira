<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class BusinessRuleException extends Exception
{
    public function __construct(
        string $message,
        protected int $status = Response::HTTP_BAD_REQUEST
    ) {
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->status;
    }
}
