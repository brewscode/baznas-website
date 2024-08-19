<?php

namespace App\Providers;

use App\Models\BankList;
use App\Models\LandingPageSetting;
use App\Models\MenuItem;
use App\Models\SocialLink;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        View::composer([
            'partials.navbar_content',
            'partials.navbar_landing',
        ], function ($view) {
            $menus = MenuItem::with(['children'])->whereNull('parent_id')->orderBy('order')->get();
            $view->with('menus', $menus);
        });

        View::composer(['partials.footer'], function ($view) {
            // get data landing page
            $data = LandingPageSetting::whereIn('setting_name', [
                'office_address',
                'office_email',
                'office_phone',
            ])->get()->toArray();

            $dataConfig = array();
            foreach ($data as $item) {
                foreach ($item as $key => $value) {
                    if (in_array($key, ['setting_name', 'setting_value'])) {
                        $dataConfig[$value] = $item['setting_value'];
                    }
                }
            }
            $dataConfig = (object) $dataConfig;
            $view->with('dataConfig', $dataConfig);
        });

        View::composer(['partials.footer'], function ($view) {
            $dataSocial = SocialLink::select('*')
                ->get();
            $view->with('dataSocial', $dataSocial);
        });

        View::composer(['partials.footer'], function ($view) {
            $dataBank = BankList::select('name', 'account_name', 'account_number', 'image')
                ->get();
            $view->with('dataBank', $dataBank);
        });
    }
}
