<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use AfricasTalking\SDK\AfricasTalking;

class AfricaTalkingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AfricasTalking::class, function () {

            $username = config('africastalking.username');
            $apiKey = config('africastalking.api_key');

            if (!$username || !$apiKey) {
                throw new \Exception("Africa's Talking credentials not configured");
            }

            $environment = config('africastalking.environment', 'sandbox');
            return new AfricasTalking($username, $apiKey, $environment);
        });
    }

    public function boot(): void
    {
        //
    }
}