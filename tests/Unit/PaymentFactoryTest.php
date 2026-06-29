<?php

namespace Tests\Unit;

use App\Enums\PaymentMethod;
use App\Payment\Factory\PaymentFactory;
use App\Payment\Gateways\CreditCardGateway;
use App\Payment\Gateways\PaypalGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_credit_card_gateway(): void
    {
        $gateway = app(PaymentFactory::class)
            ->make(PaymentMethod::CreditCard);

        $this->assertInstanceOf(
            CreditCardGateway::class,
            $gateway
        );
    }

    public function test_it_returns_paypal_gateway(): void
    {
        $gateway = app(PaymentFactory::class)
            ->make(PaymentMethod::Paypal);

        $this->assertInstanceOf(
            PaypalGateway::class,
            $gateway
        );
    }
}
