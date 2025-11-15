<?php

namespace App\Providers;
use App\Models\Passport as ModelsPassport;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        if(!\Illuminate\Support\Facades\App::routesAreCached()){
            \Laravel\Passport\Passport::routes();
        }


        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));


        Passport::tokensCan([
            'view-user' => 'View user information',
            'create-post' => 'Create a post',
            'edit-post' => 'Edit a post',

        ]);

        Passport::useClientModel(ModelsPassport::class);


        //
    }
}
