<?php

declare(strict_types=1);

namespace App\Services\Example1\Events;

use App\Services\Example1\Entities\Models\Employee;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Employee $employee,
        public array $previousData
    ) {}
}
