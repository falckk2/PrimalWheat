<?php

namespace App\Providers;

use App\Services\Agent\AgentClientInterface;
use App\Services\Agent\HttpAgentClient;
use App\Services\Marketplace\ListingFormatResolver;
use App\Services\Payments\MockPaymentProvider;
use App\Services\Payments\PaymentProviderInterface;
use App\Services\Payments\StripePaymentProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Available payment providers. New providers (Klarna, Swish, ...) are
     * added here and selected with the PAYMENT_PROVIDER env var.
     *
     * @var array<string, class-string<PaymentProviderInterface>>
     */
    protected array $paymentProviders = [
        'mock' => MockPaymentProvider::class,
        'stripe' => StripePaymentProvider::class,
    ];

    public function register(): void
    {
        $this->app->bind(PaymentProviderInterface::class, function () {
            $provider = config('payments.provider', 'mock');

            return $this->app->make(
                $this->paymentProviders[$provider]
                    ?? throw new \InvalidArgumentException("Unknown payment provider [{$provider}].")
            );
        });

        $this->app->bind(AgentClientInterface::class, HttpAgentClient::class);
        $this->app->singleton(ListingFormatResolver::class);
    }

    public function boot(): void
    {
        //
    }
}
