<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            // Users listed in ADMINISTRATOR_USERNAMES bypass ALL permission checks
            $administrator_list = config('constants.administrator_usernames');
            if (! empty($administrator_list) &&
                in_array(strtolower($user->username), explode(',', strtolower($administrator_list)))) {
                return true;
            }

            // Business Admin role bypasses all non-superadmin checks
            if (! in_array($ability, ['backup', 'superadmin', 'manage_modules'])) {
                if ($user->hasRole('Admin#'.$user->business_id)) {
                    return true;
                }
            }
        });
    }
}
