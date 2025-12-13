<?php

namespace App\Providers;

use App\Models\Employee;
use App\Policies\EmployeePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
     protected $policies = [
        Employee::class => EmployeePolicy::class,
    ];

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
        $this->registerPolicies();
        Gate::define('admin-user',function ($user) {
            return in_array($user->is_admin, [0,1]);
        });
        Paginator::useBootstrapFive();
    }
}
