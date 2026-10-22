<?php

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Horizon\Contracts\MasterSupervisorRepository;
use Laravel\Horizon\Contracts\SupervisorRepository;
use Laravel\Horizon\Horizon;

it('protects the dashboard and API for guests and members in every environment', function (string $environment) {
    $this->app->instance('env', $environment);
    $this->get('/horizon')->assertRedirect(route('login.index'));
    $this->getJson('/horizon/api/stats')->assertUnauthorized();
    $this->actingAs(User::factory()->create());
    $this->get('/horizon')->assertForbidden();
    $this->getJson('/horizon/api/stats')->assertForbidden();
    $this->withSession(['_token' => 'horizon-access-test'])
        ->postJson('/horizon/api/jobs/retry/fake-id', [], ['X-CSRF-TOKEN' => 'horizon-access-test'])
        ->assertForbidden();
})->with(['local', 'production']);

it('lets admins access the Horizon dashboard and API without real Redis in tests', function (string $environment) {
    $this->app->instance('env', $environment);
    $this->mock(MasterSupervisorRepository::class)->shouldReceive('all')->once()->andReturn([]);
    $this->mock(SupervisorRepository::class)->shouldReceive('all')->once()->andReturn([]);
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $this->get('/horizon')->assertOk()->assertSee('Horizon');
    $this->getJson('/horizon/api/masters')->assertOk()->assertExactJson([]);
})->with(['local', 'production']);

it('does not bypass the Horizon gate in local mode', function () {
    $this->app->instance('env', 'local');
    $request = Request::create('/horizon');
    $request->setUserResolver(fn () => null);
    expect(Horizon::check($request))->toBeFalse();
    $member = User::factory()->create();
    $request->setUserResolver(fn () => $member);
    expect(Horizon::check($request))->toBeFalse();
    $admin = User::factory()->create(['is_admin' => true]);
    $request->setUserResolver(fn () => $admin);
    expect(Horizon::check($request))->toBeTrue();
});
