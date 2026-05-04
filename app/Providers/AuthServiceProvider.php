<?php
namespace App\Providers;
use App\Models\Don;
use App\Policies\DonPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
class AuthServiceProvider extends ServiceProvider {
    protected $policies = [
        Don::class => DonPolicy::class,
    ];
    public function boot(): void {
        $this->registerPolicies();
    }
}
