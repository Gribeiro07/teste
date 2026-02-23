<?php

namespace App\Providers;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use App\Models\Sale;
use App\Observers\AccountObserver;
use App\Observers\SaleObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Sale::observe(SaleObserver::class);
        AccountPayable::observe(AccountObserver::class);
        AccountReceivable::observe(AccountObserver::class);
    }
}
