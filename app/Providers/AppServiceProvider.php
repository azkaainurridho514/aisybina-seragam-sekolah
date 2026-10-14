<?php

namespace App\Providers;


use App\Models\Master;
use App\Observers\MasterObserver;
use App\View\Composers\MasterComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
    public function boot(): void
    {
        //
    }
}
