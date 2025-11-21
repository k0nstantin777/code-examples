<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi;

use App\Integrations\EsNsi\Listeners\UpdateEdbEntitySubscriber;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EsNsiIntegrationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::subscribe(UpdateEdbEntitySubscriber::class);
    }
}
