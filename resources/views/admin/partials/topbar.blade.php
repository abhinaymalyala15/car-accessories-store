<header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">
    <div class="flex items-center gap-4">
        <button type="button" id="admin-sidebar-toggle" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Toggle menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        @hasSection('breadcrumb')
            @yield('breadcrumb')
        @else
            <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
        @endif
    </div>
    <div class="flex items-center gap-3">
        <span class="hidden text-sm text-slate-600 sm:inline">{{ auth()->guard('admin')->user()->name }}</span>
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent-100 text-sm font-semibold text-accent-700">{{ strtoupper(substr(auth()->guard('admin')->user()->name, 0, 1)) }}</span>
    </div>
</header>
