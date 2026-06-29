<?php

return [
    'payment' => [
        'credit_card' => App\Payment\Gateways\CreditCardGateway::class,
        'paypal'      => App\Payment\Gateways\PaypalGateway::class,

    ],
];
