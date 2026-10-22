<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use LogicException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('DemoSeeder is only available in local and testing environments.');
        }

        $admin = User::firstOrCreate(['email' => 'admin@blog.test'], [
            'name' => 'Demo Admin',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        if (! $admin->is_admin) {
            throw new LogicException('admin@blog.test already belongs to a non-admin. Existing accounts are not modified.');
        }

        $categories = collect(['Laravel', 'Design', 'Community'])->mapWithKeys(function ($name) {
            return [$name => Category::firstOrCreate(['slug' => 'demo-'.strtolower($name)], ['name' => 'Demo '.$name])];
        });

        foreach ([
            ['Laravel', 'Getting started with Laravel queues', 'Let background workers handle the work while your readers keep exploring.'],
            ['Design', 'A fresh space for your next idea', 'A thoughtful writing workspace makes sharing your ideas a little easier.'],
            ['Community', 'Building a community through stories', 'Share what you learn and start a conversation with your readers.'],
        ] as $index => [$category, $title, $intro]) {
            Blog::firstOrCreate(['slug' => 'demo-story-'.($index + 1)], [
                'user_id' => $admin->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'intro' => $intro,
                'body' => $intro."\n\nThis is a demo story. You can edit it in the admin dashboard, or create a new blog to share your own ideas.",
            ]);
        }

        $this->command?->info('Demo content is ready. Admin: admin@blog.test (new accounts use password: password). Existing accounts are unchanged.');
    }
}
