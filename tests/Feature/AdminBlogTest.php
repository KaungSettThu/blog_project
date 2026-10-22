<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
});

it('redirects guests and rejects non-admins for admin pages', function () {
    $blog = Blog::factory()->create();
    foreach (['/admin/index', '/admin/blogs/create', "/admin/blogs/{$blog->slug}/edit"] as $url) {
        $this->get($url)->assertRedirect(route('login.index'));
    }
    $this->actingAs(User::factory()->create());
    foreach (['/admin/index', '/admin/blogs/create', "/admin/blogs/{$blog->slug}/edit"] as $url) {
        $this->get($url)->assertForbidden();
    }
});

it('renders the admin empty state and navigation without Bootstrap', function () {
    $this->actingAs($this->admin)->get('/admin/index')->assertOk()
        ->assertSee('No blogs yet')->assertSee('Queue monitor')->assertSee('/horizon')
        ->assertSee('admin-sidebar')->assertDontSee('bootstrap.min.css');
});

it('paginates blogs and renders create and edit forms', function () {
    $blogs = Blog::factory(11)->create();
    $this->actingAs($this->admin)->get('/admin/index')->assertOk()
        ->assertViewHas('blogs', fn ($items) => $items->count() === 10 && $items->total() === 11);
    $this->get('/admin/index?page=2')->assertOk()->assertViewHas('blogs', fn ($items) => $items->count() === 1);
    $this->get('/admin/blogs/create')->assertOk()->assertSee('Blog content');
    $this->get(route('admin.blog.edit', $blogs->first()->slug))->assertOk()
        ->assertSee($blogs->first()->title)->assertSee('Save changes');
});

it('creates a blog with an image', function () {
    Storage::fake('public');
    $category = Category::factory()->create();
    $this->actingAs($this->admin)->post(route('admin.blog.store'), [
        'title' => 'A new story', 'intro' => 'Introduction', 'slug' => 'a-new-story',
        'body' => 'Story content', 'category_id' => $category->id,
        'img' => UploadedFile::fake()->image('cover.jpg'),
    ])->assertRedirect(route('admin.index'))->assertSessionHasNoErrors()->assertSessionHas('success');
    $blog = Blog::where('slug', 'a-new-story')->firstOrFail();
    expect($blog->user_id)->toBe($this->admin->id);
    Storage::disk('public')->assertExists($blog->img);
});

it('updates a blog and retains or replaces its image', function () {
    Storage::fake('public');
    $path = UploadedFile::fake()->image('old.jpg')->store('images', 'public');
    $blog = Blog::factory()->create(['img' => $path]);
    $data = $blog->only(['title', 'intro', 'slug', 'body', 'category_id']);
    $data['title'] = 'Updated story';
    $this->actingAs($this->admin)->post(route('admin.blog.update', $blog->slug), $data)
        ->assertRedirect(route('admin.index'))->assertSessionHasNoErrors();
    expect($blog->fresh()->title)->toBe('Updated story')->and($blog->fresh()->img)->toBe($path);
    $data['img'] = UploadedFile::fake()->image('new.jpg');
    $this->post(route('admin.blog.update', $blog->slug), $data)->assertSessionHasNoErrors();
    Storage::disk('public')->assertMissing($path);
    Storage::disk('public')->assertExists($blog->fresh()->img);
});

it('rejects duplicate slugs and invalid uploads while retaining input', function () {
    $blog = Blog::factory()->create();
    $data = $blog->only(['title', 'intro', 'slug', 'body', 'category_id']);
    $data['img'] = UploadedFile::fake()->create('document.pdf', 10, 'application/pdf');
    $this->actingAs($this->admin)->from('/admin/blogs/create')->post(route('admin.blog.store'), $data)
        ->assertRedirect('/admin/blogs/create')->assertSessionHasErrors(['slug', 'img'])
        ->assertSessionHasInput('title', $blog->title);
    $this->get('/admin/blogs/create')->assertOk()->assertSee('Please correct the highlighted fields')
        ->assertSee($blog->title);
    expect(Blog::count())->toBe(1);
});

it('adds an image to a blog that has no previous image', function () {
    Storage::fake('public');
    $blog = Blog::factory()->create(['img' => null]);
    $data = $blog->only(['title', 'intro', 'slug', 'body', 'category_id']);
    $data['img'] = UploadedFile::fake()->image('new-cover.png');
    $this->actingAs($this->admin)->post(route('admin.blog.update', $blog->slug), $data)
        ->assertRedirect(route('admin.index'))->assertSessionHasNoErrors();
    Storage::disk('public')->assertExists($blog->fresh()->img);
});

it('validates required fields and category references', function () {
    $this->actingAs($this->admin)->post(route('admin.blog.store'), ['category_id' => 999])
        ->assertSessionHasErrors(['title', 'intro', 'slug', 'body', 'img', 'category_id']);
    expect(Blog::count())->toBe(0);
});

it('only deletes blogs through an authorized DELETE request', function () {
    $blog = Blog::factory()->create();
    $url = route('admin.blog.destroy', $blog->slug);
    $this->delete($url)->assertRedirect(route('login.index'));
    $this->actingAs(User::factory()->create())->delete($url)->assertForbidden();
    $this->actingAs($this->admin)->get($url)->assertStatus(405);
    $this->assertModelExists($blog);
    $this->delete($url)->assertRedirect(route('admin.index'))->assertSessionHas('success');
    $this->assertModelMissing($blog);
});

it('rejects non-admin create and update requests', function () {
    $blog = Blog::factory()->create();
    $this->actingAs(User::factory()->create())->post(route('admin.blog.store'), [])->assertForbidden();
    $this->post(route('admin.blog.update', $blog->slug), [])->assertForbidden();
});

it('keeps public blog and authentication pages on the existing layout', function () {
    $blog = Blog::factory()->create();
    foreach (['/', '/blogs/'.$blog->slug, '/login', '/register'] as $url) {
        $this->get($url)->assertOk()->assertSee('bootstrap.min.css')->assertDontSee('admin-sidebar');
    }
});
