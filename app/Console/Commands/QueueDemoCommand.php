<?php

namespace App\Console\Commands;

use App\Jobs\QueueDemoJob;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Throwable;

class QueueDemoCommand extends Command
{
    protected $signature = 'queue:demo {--count=5 : Number of jobs (1-100)} {--delay=0 : Delay in seconds (0-3600)} {--fail : Intentionally fail every attempt}';

    protected $description = 'Dispatch log-only demo jobs to Redis and inspect them in Horizon';

    public function handle(): int
    {
        $count = filter_var($this->option('count'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
        $delay = filter_var($this->option('delay'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 3600]]);

        if ($count === false || $delay === false) {
            $this->error('Use an integer --count between 1 and 100 and --delay between 0 and 3600.');

            return self::INVALID;
        }

        $runId = (string) Str::uuid();
        $dispatched = 0;

        try {
            for ($number = 1; $number <= $count; $number++) {
                $job = new QueueDemoJob($runId, $number, (bool) $this->option('fail'));
                $job->delay(now()->addSeconds($delay));
                dispatch($job);
                $dispatched++;
            }
        } catch (Throwable $exception) {
            $this->error("Dispatched {$dispatched}/{$count} jobs for run {$runId}. Check Redis connection settings and retry.");

            return self::FAILURE;
        }

        $this->info("Dispatched {$count} demo jobs to redis/default. Run ID: {$runId}");
        $this->line('Start php artisan horizon, then open /horizon as an admin. Filter by tag run:'.$runId);

        if ($this->option('fail')) {
            $this->warn('These jobs intentionally fail on every attempt, including manual retries.');
        }

        return self::SUCCESS;
    }
}
