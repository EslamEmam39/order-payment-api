<?php

namespace App\Payment\Factory;

use App\Enums\PaymentMethod;
use App\Exceptions\PaymentGatewayNotFoundException;
use App\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Contracts\Container\Container;

class PaymentFactory
{
    public function __construct(
        private readonly Container $container
    ) {}

    public function make(PaymentMethod $method): PaymentGatewayInterface
    {

        $gateway = config("gateways.payment.{$method->value}");

        if (! $gateway) {
            throw new PaymentGatewayNotFoundException($method->value);
        }

        return $this->container->make($gateway);
    }
}
