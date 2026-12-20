<?php

namespace App\Providers;

use App\Models\Country;
use App\Models\Course;
use App\Models\Member;
use App\Models\Service;
use App\Models\Settings;
use App\Models\Social;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        $settings = Schema::hasTable('settings') ? Settings::pluck('value', 'key') : collect();
        View::share('settings', $settings);

        $socials = Schema::hasTable('socials')
            ? Social::where('status', 1)->orderBy('order')->get()
            : collect();
        View::share('socials', $socials);

        $header_services = Schema::hasTable('services')
            ? Service::where('status', 1)->orderBy('order')->get()
            : collect();
        View::Share('header_services', $header_services);

        $footer_countries = Schema::hasTable('countries')
            ? Country::where('status', 1)->orderBy('order')->get()
            : collect();
        View::Share('footer_countries', $footer_countries);
        
        $footer_countries_1 = Schema::hasTable('countries')
            ? Country::where('status', 1)->orderBy('order')->limit(5)->get()
            : collect();
        View::Share('footer_countries_1', $footer_countries_1);

        $footer_course = Schema::hasTable('courses')
            ? Course::where('status', 1)->orderBy('order')->limit(5)->get()
            : collect();
        View::Share('footer_course', $footer_course);

        $footer_services = Schema::hasTable('services')
            ? Service::where('status', 1)->orderBy('order')->limit(5)->get()
            : collect();
        View::Share('footer_services', $footer_services);

        $footerpartner = Schema::hasTable('members')
            ? Member::where('status', 1)->orderBy('order')->limit(5)->get()
            : collect();
        View::Share('footerpartner', $footerpartner);

        Paginator::useBootstrapFive();
    }
}
