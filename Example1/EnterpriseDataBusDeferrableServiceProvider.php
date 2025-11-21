<?php

declare(strict_types=1);

namespace App\Services\Example1;

use App\Services\Example1\Entities\Repositories\ApiTokenRepository;
use App\Services\Example1\Entities\Repositories\ApiUserRepository;
use App\Services\Example1\Entities\Repositories\AttachmentRepository;
use App\Services\Example1\Entities\Repositories\BatchRequestRepository;
use App\Services\Example1\Entities\Repositories\ContractRepository;
use App\Services\Example1\Entities\Repositories\CounterpartyRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\ApiTokenEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\ApiUserEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\AttachmentEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\BatchRequestEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\ContractEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\CounterpartyEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\EmployeeEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\InvoiceEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\OrganizationEloquentRepository;
use App\Services\Example1\Entities\Repositories\Eloquent\PersonEloquentRepository;
use App\Services\Example1\Entities\Repositories\EmployeeRepository;
use App\Services\Example1\Entities\Repositories\InvoiceRepository;
use App\Services\Example1\Entities\Repositories\OrganizationRepository;
use App\Services\Example1\Entities\Repositories\PersonRepository;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

final class Example1DeferrableServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton(
            OrganizationRepository::class,
            OrganizationEloquentRepository::class
        );
        $this->app->singleton(
            CounterpartyRepository::class,
            CounterpartyEloquentRepository::class
        );
        $this->app->singleton(
            ContractRepository::class,
            ContractEloquentRepository::class
        );
        $this->app->singleton(
            InvoiceRepository::class,
            InvoiceEloquentRepository::class
        );
        $this->app->singleton(
            EmployeeRepository::class,
            EmployeeEloquentRepository::class
        );
        $this->app->singleton(
            PersonRepository::class,
            PersonEloquentRepository::class
        );
        $this->app->singleton(
            ApiUserRepository::class,
            ApiUserEloquentRepository::class
        );
        $this->app->singleton(
            ApiTokenRepository::class,
            ApiTokenEloquentRepository::class
        );
        $this->app->singleton(
            BatchRequestRepository::class,
            BatchRequestEloquentRepository::class
        );
        $this->app->singleton(
            AttachmentRepository::class,
            AttachmentEloquentRepository::class
        );
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            OrganizationRepository::class,
            CounterpartyRepository::class,
            ContractRepository::class,
            InvoiceRepository::class,
            EmployeeRepository::class,
            PersonRepository::class,
            ApiUserRepository::class,
            ApiTokenRepository::class,
            BatchRequestRepository::class,
            AttachmentRepository::class,
        ];
    }
}
