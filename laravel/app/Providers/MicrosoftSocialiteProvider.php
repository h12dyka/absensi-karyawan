<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\MicrosoftProvider;


class MicrosoftSocialiteProvider extends ServiceProvider
{
    public function boot()
    {
        Socialite::extend('microsoft', function ($app) {
            $config = $app['config']['services.microsoft'];

            return new MicrosoftProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect']
            );
        });
    }
}