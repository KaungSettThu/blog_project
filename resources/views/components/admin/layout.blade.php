@props(['title' => 'All blogs', 'description' => 'Manage your stories and keep your readers inspired.'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Creative Coder Admin</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script>try { document.documentElement.classList.toggle('dark', localStorage.getItem('blog.admin.darkMode') === 'true'); } catch (e) {}</script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body x-data="adminLayout" @keydown.escape.window="if (mobileOpen) closeSidebar(); userOpen = false" @resize.window="desktop = window.innerWidth >= 1024; if (desktop) mobileOpen = false" class="bg-body dark:bg-gray-950">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:p-3">Skip to content</a>
    <div class="min-h-screen lg:flex">
        <div x-cloak x-show="mobileOpen" x-transition.opacity @click="closeSidebar()" class="fixed inset-0 z-30 bg-gray-950/50 lg:hidden" aria-hidden="true"></div>
        <aside id="admin-sidebar" :class="{'translate-x-0': mobileOpen, '-translate-x-full': !mobileOpen, 'lg:w-[88px]': collapsed, 'lg:w-[280px]': !collapsed}" :inert="!desktop && !mobileOpen" class="fixed inset-y-0 left-0 z-40 flex w-[280px] -translate-x-full shrink-0 flex-col border-r border-gray-200 bg-white transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 dark:border-gray-800 dark:bg-gray-900" aria-label="Admin navigation">
            <div class="flex h-24 items-center gap-3 px-6">
                <a href="{{ route('admin.index') }}" class="flex min-w-0 items-center gap-3" aria-label="Creative Coder admin home">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary text-xl font-semibold text-white">C<span class="text-brand-200">.</span></span>
                    <span :class="collapsed ? 'lg:hidden' : ''" class="whitespace-nowrap"><span class="block text-lg font-semibold tracking-tight text-gray-900 dark:text-white">Creative Coder</span><span class="block text-xs text-gray-400">CONTENT STUDIO</span></span>
                </a>
                <button x-ref="closeSidebar" @click="closeSidebar()" type="button" class="admin-icon-button ml-auto lg:hidden" aria-label="Close navigation"><x-admin.icon name="close"/></button>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-5">
                <p :class="collapsed ? 'lg:hidden' : ''" class="mb-4 px-4 text-xs font-medium uppercase tracking-widest text-gray-400">Workspace</p>
                @foreach ([['admin.index', 'grid', 'All blogs'], ['admin.blog.create', 'plus', 'Create blog']] as [$route, $icon, $label])
                    @php($active = request()->routeIs($route) || ($route === 'admin.index' && request()->routeIs('admin.blog.edit')))
                    <a href="{{ route($route) }}" @class(['menu-item py-3', 'menu-item-active' => $active, 'text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800' => !$active]) @if($active) aria-current="page" @endif title="{{ $label }}">
                        <x-admin.icon :name="$icon" class="size-5 shrink-0"/><span :class="collapsed ? 'lg:hidden' : ''">{{ $label }}</span>
                    </a>
                @endforeach
                <a href="{{ route('horizon.index') }}" class="menu-item py-3 text-gray-500 dark:text-gray-400" title="Queue monitor"><x-admin.icon name="queue" class="size-5 shrink-0"/><span :class="collapsed ? 'lg:hidden' : ''">Queue monitor</span></a>
                <div class="my-6 border-t border-gray-100 dark:border-gray-800"></div>
                <a href="{{ route('blog.index') }}" class="menu-item py-3 text-gray-500 dark:text-gray-400" title="View website"><x-admin.icon name="arrow" class="size-5 shrink-0"/><span :class="collapsed ? 'lg:hidden' : ''">View website</span></a>
            </nav>
            <div :class="collapsed ? 'lg:hidden' : ''" class="m-5 rounded-xl bg-brand-50 p-4 dark:bg-gray-800">
                <p class="text-sm font-medium text-gray-900 dark:text-white">Your next story starts here.</p>
                <p class="mt-1 text-xs leading-5 text-gray-500 dark:text-gray-400">Share an idea, teach something new, or keep your community updated.</p>
                <a href="{{ route('admin.blog.create') }}" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary dark:text-brand-300">Write a blog <x-admin.icon name="arrow" class="size-4"/></a>
            </div>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex h-20 items-center justify-between gap-3 border-b border-gray-200 bg-white px-4 sm:px-8 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center gap-4">
                    <button x-ref="sidebarToggle" @click="toggleSidebar()" :aria-expanded="desktop ? !collapsed : mobileOpen" aria-controls="admin-sidebar" type="button" class="admin-icon-button border border-gray-200 dark:border-gray-700" aria-label="Toggle navigation"><x-admin.icon name="menu"/></button>
                    <span class="hidden text-sm text-gray-400 sm:block">Workspace <span class="mx-2 text-gray-300">/</span> <span class="text-gray-700 dark:text-gray-200">{{ $title }}</span></span>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <button @click="darkMode = !darkMode" type="button" class="admin-icon-button" :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'"><span x-show="!darkMode"><x-admin.icon name="moon"/></span><span x-cloak x-show="darkMode"><x-admin.icon name="sun"/></span></button>
                    <div class="relative" @click.outside="userOpen = false">
                        <button @click="userOpen = !userOpen" :aria-expanded="userOpen" type="button" class="flex items-center gap-3 rounded-lg p-1 focus-visible:outline-2 focus-visible:outline-primary" aria-label="Account menu">
                            <span class="flex size-10 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-primary">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="hidden text-left sm:block"><span class="block text-sm font-medium text-gray-800 dark:text-white">{{ auth()->user()->name }}</span><span class="block text-xs text-gray-400">Administrator</span></span>
                            <x-admin.icon name="chevron" class="size-4 text-gray-400"/>
                        </button>
                        <div x-cloak x-show="userOpen" x-transition class="admin-panel absolute right-0 mt-3 w-56 p-2">
                            <p class="truncate px-3 py-2 text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            <form action="{{ route('register.logout') }}" method="POST">@csrf<button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-800"><x-admin.icon name="logout"/> Sign out</button></form>
                        </div>
                    </div>
                </div>
            </header>
            <main id="main-content" class="mx-auto max-w-[1600px] p-4 sm:p-8">
                <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
                    <div><p class="mb-1 text-xs font-medium uppercase tracking-widest text-primary dark:text-brand-300">Blog management</p><h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl dark:text-white">{{ $title }}</h1><p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p></div>
                    @isset($actions)<div>{{ $actions }}</div>@endisset
                </div>
                @if(session('success'))<div role="status" class="mb-6 flex items-center gap-2 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-800 dark:border-success-800 dark:bg-success-950 dark:text-success-200"><x-admin.icon name="check"/>{{ session('success') }}</div>@endif
                {{ $slot }}
            </main>
            <footer class="px-4 py-6 text-xs text-gray-400 sm:px-8">© {{ date('Y') }} Creative Coder <span class="mx-2">·</span> Made for your stories</footer>
        </div>
    </div>
</body>
</html>
