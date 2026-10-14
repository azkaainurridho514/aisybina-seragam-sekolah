<?php

namespace App\View\Composers;

use App\Support\SiteCache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MasterComposer
{
    private const COLUMNS = [
        'index' => ['name', 'header_slug', 'footer_slug', 'description', 'image_header', 'about_us', 'whatsapp', 'shopee', 'tiktok', 'facebook', 'address'],
        'detail' => ['name', 'footer_slug', 'whatsapp', 'shopee', 'tiktok', 'facebook', 'address'],
        'checkout' => ['name', 'footer_slug', 'whatsapp', 'shopee', 'tiktok', 'facebook', 'address'],
    ];

    public function compose(View $view): void
    {
        $name = $view->name();

        $master = SiteCache::remember(
            'master',
            $name,
            fn () => DB::table('master')
                ->select(self::COLUMNS[$name])
                ->first()
        );

        $view->with('master', $master);
    }
}