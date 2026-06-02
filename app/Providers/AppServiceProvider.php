<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Livewire v3 defaults to "layouts::app" when no app config is published.
        // This project stores layouts in resources/views/components/layouts.
        config()->set('livewire.component_layout', 'components.layouts.app');
    }
}
