<?php

namespace App\Providers;

use App\View\Composers\MasterComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $pages = [
            'index',
            'detail',
            'checkout',
        ];

        View::composer($pages, MasterComposer::class);
    }
}