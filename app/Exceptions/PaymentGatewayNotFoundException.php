<?php

namespace App\Exceptions;

use Exception;

class PaymentGatewayNotFoundException extends Exception
{
    public function __construct(string $gateway)
    {
        parent::__construct(
            "Unsupported payment gateway [{$gateway}]."
        );
    }
}
