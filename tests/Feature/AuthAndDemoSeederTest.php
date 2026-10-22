<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Hash;

it('registers a regular user and validates duplicate emails', function () {
    $this->post('/register', ['name' => 'New Reader', 'email' => 'reader@example.test', 'password' => 'longpassword'])
        ->assertRedirect('/')->assertSessionHasNoErrors();
    $user = User::where('email', 'reader@example.test')->firstOrFail();
    expect($user->is_admin)->toBeFalse()->and(Hash::check('longpassword', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
    $this->post('/register', ['name' => 'New Reader', 'email' => $user->email, 'password' => 'longpassword'])
        ->assertSessionHasErrors('email');
});

it('logs an admin into their intended dashboard', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $this->get('/admin/index')->assertRedirect(route('login.index'));
    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/index');
    $this->assertAuthenticatedAs($admin);
});

it('seeds demo data repeatedly without overwriting content or passwords', function () {
    $this->seed(DemoSeeder::class);
    $admin = User::where('email', 'admin@blog.test')->firstOrFail();
    expect($admin->is_admin)->toBeTrue()->and(Hash::check('password', $admin->password))->toBeTrue();
    $admin->update(['password' => 'new-password']);
    Blog::first()->update(['title' => 'Edited demo']);
    $this->seed(DemoSeeder::class);
    expect(User::count())->toBe(1)->and(Blog::count())->toBe(3)->and(Category::count())->toBe(3)
        ->and(Blog::first()->title)->toBe('Edited demo')
        ->and(Hash::check('new-password', $admin->fresh()->password))->toBeTrue();
});

it('refuses to elevate an existing non-admin demo email', function () {
    $member = User::factory()->create(['email' => 'admin@blog.test']);
    expect(fn () => $this->seed(DemoSeeder::class))->toThrow(LogicException::class);
    expect($member->fresh()->is_admin)->toBeFalse();
});

it('refuses demo seeding in production', function () {
    $this->app->instance('env', 'production');
    expect(fn () => $this->seed(DemoSeeder::class))->toThrow(LogicException::class);
    expect(User::count())->toBe(0);
});
