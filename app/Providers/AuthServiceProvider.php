<?php

namespace App\Providers;

use App\Models\Voice;
use App\Policies\VoicePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Voice::class => VoicePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define a gate for users to only access their own voice records
        Gate::define('manage-voice', function ($user, $voice) {
            return $user->id === $voice->id_user;
        });

        // Define a gate for super admin access
        Gate::define('super-admin', function ($user) {
            return $user->isSuperAdmin();
        });

        // Define a gate for managing roles (super admin only)
        Gate::define('manage-roles', function ($user) {
            return $user->isSuperAdmin();
        });

        // Define a gate for assigning roles to users (super admin only)
        Gate::define('assign-roles', function ($user) {
            return $user->isSuperAdmin();
        });

        // Define a gate for managing user settings (super admin only)
        Gate::define('manage-user-settings', function ($user) {
            return $user->isSuperAdmin();
        });

        // Define a gate for managing user passwords (super admin only)
        Gate::define('manage-user-passwords', function ($user) {
            return $user->isSuperAdmin();
        });
    }
}
