<?php

namespace App\Providers;

use App\Models\Village;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer([
            'admin.dashboard',
            'admin.applications.create',
            'applications.index',
            'applications.show',
            'admin.villages',
            'admin.templates',
            'admin.reports',
        ], function ($view) {
            $dnsAttentionCount = 0;
            try {
                if (Schema::hasTable('villages')) {
                    $dnsAttentionCount = Village::whereNotNull('dns')
                        ->where(function ($query) {
                            $query->whereNull('dns_status')->orWhereNotIn('dns_status', ['Pending', 'Nonaktif']);
                        })
                        ->whereNotNull('dns_expires_at')
                        ->whereDate('dns_expires_at', '<=', today()->addDays(30))
                        ->count();
                }
            } catch (\Throwable $e) {
                $dnsAttentionCount = 0;
            }

            $view->with('dnsAttentionCount', $dnsAttentionCount);
        });
    }
}
