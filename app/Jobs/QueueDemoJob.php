<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class QueueDemoJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 3;

    public function __construct(
        public string $runId,
        public int $number,
        public bool $shouldFail = false,
    ) {
        $this->onConnection('redis')->onQueue('default');
    }

    public function handle(): void
    {
        Log::info('Queue demo started', $this->context());

        if ($this->shouldFail) {
            throw new RuntimeException("Intentional queue demo failure: {$this->runId} / {$this->number}");
        }

        Log::info('Queue demo completed', $this->context());
    }

    public function failed(?Throwable $exception): void
    {
        Log::warning('Queue demo failed after retries', $this->context());
    }

    public function tags(): array
    {
        return ['queue-demo', 'run:'.$this->runId, $this->shouldFail ? 'demo:failure' : 'demo:success'];
    }

    private function context(): array
    {
        return ['run_id' => $this->runId, 'job_number' => $this->number, 'attempt' => $this->attempts()];
    }
}
