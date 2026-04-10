<?php

namespace App\Providers;

use App\Models\Attendance;
use carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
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
         Paginator::useBootstrap();
            Model::unguard();

       view()->share('unreadCount', \App\Models\Student::where('is_read', 0)->count());


        view()->share('attendanceCount', \App\Models\Attendance::whereDate('created_at', \Carbon\Carbon::today())->count());
    }

}
