<?php

use App\Mail\SubscriberMail;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('queues email only for subscribers other than the comment author', function () {
    Mail::fake();
    $blog = Blog::factory()->create();
    $author = User::factory()->create();
    $subscriber = User::factory()->create();
    $blog->subscribers()->attach([$author->id, $subscriber->id]);
    $this->actingAs($author)->post(route('comment.store', $blog->slug), ['body' => 'A useful story!'])
        ->assertRedirect('/blogs/'.$blog->slug);
    $this->assertDatabaseHas('comments', ['blog_id' => $blog->id, 'user_id' => $author->id, 'body' => 'A useful story!']);
    Mail::assertQueued(SubscriberMail::class, fn ($mail) => $mail->hasTo($subscriber->email) && $mail->queue === 'default' && $mail->blog->is($blog));
    Mail::assertQueuedCount(1);
    Mail::assertNotOutgoing(SubscriberMail::class, fn ($mail) => $mail->hasTo($author->email));
});

it('does not queue mail for an invalid comment', function () {
    Mail::fake();
    $blog = Blog::factory()->create();
    $this->actingAs(User::factory()->create())->post(route('comment.store', $blog->slug), [])->assertSessionHasErrors('body');
    Mail::assertNothingOutgoing();
});
