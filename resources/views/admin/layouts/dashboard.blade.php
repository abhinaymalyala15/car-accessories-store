@extends('admin.layouts.app')

@section('body')
    <div class="flex min-h-screen bg-slate-100">
        @include('admin.partials.sidebar')

        <div class="flex flex-1 flex-col lg:pl-64">
            @include('admin.partials.topbar')

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-30 bg-black/50 opacity-0 transition-opacity pointer-events-none lg:hidden" aria-hidden="true"></div>

    @stack('scripts')
    <script>
    (function() {
        var sidebar = document.getElementById('admin-sidebar');
        var toggle = document.getElementById('admin-sidebar-toggle');
        var backdrop = document.getElementById('admin-sidebar-backdrop');
        if (sidebar && toggle) {
            toggle.addEventListener('click', function() {
                sidebar.classList.toggle('-translate-x-full');
                if (backdrop) { backdrop.classList.toggle('opacity-0'); backdrop.classList.toggle('pointer-events-none'); }
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', function() {
                if (sidebar) sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
            });
        }
    })();
    </script>
@endsection
