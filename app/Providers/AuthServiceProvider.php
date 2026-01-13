<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Las policies del sistema.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Credito::class => \App\Policies\CreditoPolicy::class,
        \App\Filament\Resources\FinanzasResource::class => \App\Policies\FinanzasPolicy::class,
        
    ];
    

    /**
     * Bootstrap para cualquier autenticación / autorización.
     */
    public function boot(): void
    {
        //
        // Opcional si usas el array $policies:
        $this->registerPolicies();
    }
}
