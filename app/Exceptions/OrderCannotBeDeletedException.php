<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class OrderCannotBeDeletedException extends ApiException
{
    public function __construct()
    {
        parent::__construct(
            message: 'Cannot delete an order with associated payments.',
            statusCode: Response::HTTP_CONFLICT
        );
    }
}
