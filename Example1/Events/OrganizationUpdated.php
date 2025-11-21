<?php

namespace App\Services\Example1\Events;

use App\Services\Example1\Entities\Models\Organization;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrganizationUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Organization $organization, public array $previousData = []) {}
}
