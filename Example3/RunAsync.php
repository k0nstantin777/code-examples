<?php


use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

final class RunAsync implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Batchable;
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly array $callable,
        public readonly array $params,
        public int|string $jobId = '',
        public int $tries = 20,
        public int $timeout = 60,
        public int $uniqueFor = 300, // 5 minutes
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        call_user_func_array($this->callable, $this->params);
    }

    public function uniqueId(): string
    {
        return md5(implode(
            ',',
            array_merge(
                [
                    is_string($this->callable[0]) ? $this->callable[0] : get_class($this->callable[0]),
                    $this->callable[1],
                ],
                [$this->jobId]
            )
        ));
    }

    public function tags(): array
    {
        return [
            sprintf(
                '%s::%s(%s)',
                is_string($this->callable[0]) ? $this->callable[0] : get_class($this->callable[0]),
                $this->callable[1],
                $this->jobId,
            ),
        ];
    }

    public function middleware(): array
    {
        return [new WithoutOverlapping($this->uniqueId(), $this->timeout + 1, $this->uniqueFor + 1)];
    }
}
