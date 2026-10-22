<x-admin.layout>
    <x-slot:actions><a href="{{ route('admin.blog.create') }}" class="admin-button admin-button-primary"><x-admin.icon name="plus"/>Create blog</a></x-slot:actions>
    <div class="mb-7 grid gap-4 sm:grid-cols-3">
        <div class="admin-panel flex items-center gap-4 p-5"><span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-primary dark:bg-brand-500/10"><x-admin.icon name="file" class="size-6"/></span><div><p class="text-sm text-gray-500 dark:text-gray-400">Total blogs</p><p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($blogs->total()) }}</p></div></div>
        <div class="admin-panel flex items-center gap-4 p-5"><span class="flex size-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500 dark:bg-orange-500/10"><x-admin.icon name="folder" class="size-6"/></span><div><p class="text-sm text-gray-500 dark:text-gray-400">Categories</p><p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($categoryCount) }}</p></div></div>
        <a href="{{ route('horizon.index') }}" class="admin-panel group flex items-center gap-4 p-5 transition hover:border-primary"><span class="flex size-12 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/10"><x-admin.icon name="queue" class="size-6"/></span><div><p class="text-sm text-gray-500 dark:text-gray-400">Background jobs</p><p class="mt-1 text-base font-semibold text-gray-900 dark:text-white">Open Horizon</p></div><x-admin.icon name="arrow" class="ml-auto size-5 text-gray-400 group-hover:text-primary"/></a>
    </div>
    <section class="admin-panel overflow-hidden" aria-labelledby="blogs-heading">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-6 py-5 dark:border-gray-800"><div><h2 id="blogs-heading" class="text-lg font-semibold text-gray-900 dark:text-white">All blogs</h2><p class="mt-1 text-sm text-gray-500">Your content, all in one place.</p></div><span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">{{ $blogs->total() }} blogs</span></div>
        @if($blogs->isEmpty())
            <div class="px-6 py-16 text-center"><span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-brand-50 text-primary dark:bg-gray-800"><x-admin.icon name="file" class="size-7"/></span><h3 class="text-lg font-semibold text-gray-900 dark:text-white">No blogs yet</h3><p class="mt-2 text-sm text-gray-500">Write your first story and share it with your readers.</p><a href="{{ route('admin.blog.create') }}" class="admin-button admin-button-primary mt-5"><x-admin.icon name="plus"/>Create your first blog</a></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs font-medium uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:bg-gray-950/40"><tr><th class="w-16 px-6 py-3.5" scope="col">#</th><th class="px-6 py-3.5" scope="col">Blog</th><th class="px-6 py-3.5" scope="col">Category</th><th class="px-6 py-3.5" scope="col">Author</th><th class="px-6 py-3.5" scope="col">Created</th><th class="px-6 py-3.5 text-right" scope="col">Actions</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($blogs as $blog)
                            <tr class="transition hover:bg-gray-50/70 dark:hover:bg-gray-800/30">
                                <td class="px-6 py-5 text-gray-400">{{ $blogs->firstItem() + $loop->index }}</td>
                                <td class="min-w-[320px] max-w-sm px-6 py-5"><div class="flex items-center gap-3"><span class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-brand-50 text-primary dark:bg-gray-800">@if($blog->img)<img src="{{ asset('storage/'.$blog->img) }}" class="h-full w-full object-cover" alt="" loading="lazy">@else<x-admin.icon name="file"/>@endif</span><div class="min-w-0"><a href="{{ route('admin.blog.edit', $blog->slug) }}" class="line-clamp-1 font-medium text-gray-900 hover:text-primary dark:text-white">{{ $blog->title }}</a><p class="mt-1 line-clamp-1 text-xs text-gray-500" title="{{ $blog->intro }}">{{ $blog->intro }}</p><p class="mt-1 truncate text-xs text-gray-400">/{{ $blog->slug }}</p></div></div></td>
                                <td class="px-6 py-5"><span class="inline-flex whitespace-nowrap rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-primary dark:bg-brand-500/10 dark:text-brand-300">{{ $blog->category?->name ?? 'Uncategorized' }}</span></td>
                                <td class="whitespace-nowrap px-6 py-5 text-gray-600 dark:text-gray-300">{{ $blog->author?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-6 py-5 text-gray-500">{{ $blog->created_at?->format('M d, Y') }}</td>
                                <td class="px-6 py-5"><div class="flex justify-end gap-1"><a href="{{ route('admin.blog.edit', $blog->slug) }}" class="admin-icon-button" aria-label="Edit {{ $blog->title }}" title="Edit blog"><x-admin.icon name="edit"/></a><form action="{{ route('admin.blog.destroy', $blog->slug) }}" method="POST" @submit="if (!window.confirm('Delete this blog? This cannot be undone.')) $event.preventDefault()">@csrf @method('DELETE')<button type="submit" class="admin-icon-button hover:text-error-600" aria-label="Delete {{ $blog->title }}" title="Delete blog"><x-admin.icon name="trash"/></button></form></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($blogs->hasPages())<div class="border-t border-gray-200 px-6 py-4 dark:border-gray-800">{{ $blogs->links('pagination::tailwind') }}</div>@endif
        @endif
    </section>
</x-admin.layout>
