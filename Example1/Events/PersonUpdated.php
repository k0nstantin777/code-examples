<?php

declare(strict_types=1);

namespace App\Services\Example1\Events;

use App\Services\Example1\Entities\Models\Person;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PersonUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Person $person,
        public array $previousData
    ) {}
}
