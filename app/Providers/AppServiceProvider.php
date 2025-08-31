<?php

namespace App\Providers;

use App\Models\Minute;
use App\Policies\MinutePolicy;
// use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Minute::class => MinutePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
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
        Blade::component('components.modal', 'modal');
        $this->registerPolicies();
    }

}
