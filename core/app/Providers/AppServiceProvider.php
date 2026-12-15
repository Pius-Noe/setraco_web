<?php

namespace App\Providers;

use App\Constants\Status;
use App\Models\AdminNotification;
use App\Models\Deposit;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Page;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $general = gs();
        $activeTemplate = activeTemplate();
        $viewShare['general'] = $general;
        $viewShare['activeTemplate'] = $activeTemplate;
        $viewShare['activeTemplateTrue'] = activeTemplate(true);
        $viewShare['emptyMessage'] = 'Data not found';

        // J16.4 : tolérant pendant migrate sur base vide (tables absentes)
        try {
            $viewShare['language'] = \Illuminate\Support\Facades\Schema::hasTable('languages')
                ? Language::all()
                : collect();
            $viewShare['pages'] = \Illuminate\Support\Facades\Schema::hasTable('pages')
                ? Page::where('tempname', $activeTemplate)->where('is_default', Status::NO)->get()
                : collect();
        } catch (\Throwable $e) {
            $viewShare['language'] = collect();
            $viewShare['pages'] = collect();
        }

        view()->share($viewShare);


        // Phase 3 J9 : compteurs MLM optionnels (tables/colonnes absentes → 0)
        view()->composer('admin.partials.sidenav', function ($view) {
            $safeCount = function (callable $cb) {
                try {
                    return (int) $cb();
                } catch (\Throwable $e) {
                    return 0;
                }
            };
            $view->with([
                'bannedUsersCount'           => $safeCount(fn () => User::banned()->count()),
                'emailUnverifiedUsersCount'  => $safeCount(fn () => User::emailUnverified()->count()),
                'mobileUnverifiedUsersCount' => $safeCount(fn () => User::mobileUnverified()->count()),
                'kycUnverifiedUsersCount'    => $safeCount(fn () => User::kycUnverified()->count()),
                'kycPendingUsersCount'       => $safeCount(fn () => User::kycPending()->count()),
                'pendingTicketCount'         => $safeCount(fn () => SupportTicket::whereIn('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count()),
                'pendingDepositsCount'       => $safeCount(fn () => Deposit::pending()->count()),
                'pendingWithdrawCount'       => $safeCount(fn () => Withdrawal::pending()->count()),
            ]);
        });

        view()->composer('admin.partials.topnav', function ($view) {
            $safe = function (callable $cb, $fallback) {
                try {
                    return $cb();
                } catch (\Throwable $e) {
                    return $fallback;
                }
            };
            $view->with([
                'adminNotifications' => $safe(
                    fn () => AdminNotification::where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                    collect()
                ),
                'adminNotificationCount' => $safe(
                    fn () => AdminNotification::where('is_read', Status::NO)->count(),
                    0
                ),
            ]);
        });

        view()->composer('partials.seo', function ($view) {
            $seo = null;
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('frontends')) {
                    $seo = Frontend::where('data_keys', 'seo.data')->first();
                }
            } catch (\Throwable $e) {
                $seo = null;
            }
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        if (!empty($general->force_ssl)) {
            \URL::forceScheme('https');
        }


        Paginator::useBootstrapFour();
    }
}
