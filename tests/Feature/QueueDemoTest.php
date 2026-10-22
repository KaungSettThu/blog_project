<?php

use App\Jobs\QueueDemoJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

it('dispatches tagged jobs with the requested delay and failure mode', function () {
    Queue::fake();
    $this->freezeTime();
    $this->artisan('queue:demo', ['--count' => 3, '--delay' => 10, '--fail' => true])->assertSuccessful();
    Queue::assertPushed(QueueDemoJob::class, 3);
    Queue::assertPushedOn('default', QueueDemoJob::class, fn ($job) => $job->connection === 'redis' && $job->shouldFail && $job->delay->equalTo(now()->addSeconds(10))
        && in_array('run:'.$job->runId, $job->tags()));
    expect(Queue::pushed(QueueDemoJob::class)->pluck('job.runId')->unique())->toHaveCount(1);
});

it('dispatches five successful demo jobs by default', function () {
    Queue::fake();
    $this->artisan('queue:demo')->assertSuccessful();
    Queue::assertPushed(QueueDemoJob::class, 5);
    Queue::assertPushed(QueueDemoJob::class, fn ($job) => ! $job->shouldFail);
});

it('rejects invalid options before dispatching jobs', function (array $options) {
    Queue::fake();
    $this->artisan('queue:demo', $options)->assertExitCode(2);
    Queue::assertNothingPushed();
})->with([
    [['--count' => 0]], [['--count' => 101]], [['--count' => 'oops']],
    [['--count' => '1.5']], [['--delay' => -1]], [['--delay' => 3601]], [['--delay' => 'soon']],
]);

it('logs successful jobs without sending mail', function () {
    Log::spy();
    Mail::fake();
    (new QueueDemoJob('test-run', 1))->handle();
    Log::shouldHaveReceived('info')->with('Queue demo completed', ['run_id' => 'test-run', 'job_number' => 1, 'attempt' => 1])->once();
    Mail::assertNothingOutgoing();
});

it('intentionally fails on every attempt and logs exhaustion', function () {
    Log::spy();
    $job = new QueueDemoJob('failure-run', 1, true);
    expect(fn () => $job->handle())->toThrow(RuntimeException::class, 'Intentional queue demo failure');
    expect(fn () => $job->handle())->toThrow(RuntimeException::class, 'Intentional queue demo failure');
    $job->failed(new RuntimeException('demo'));
    Log::shouldHaveReceived('warning')->once();
});
