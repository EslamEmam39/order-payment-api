<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class OrderNotConfirmedException extends ApiException
{
    public function __construct()
    {
        parent::__construct(
            message: 'Payments can only be processed for confirmed orders.',
            statusCode: Response::HTTP_CONFLICT
        );
    }
}
