@extends('admin.layouts.app')

@section('title', 'Admin Login')

@section('body')
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 px-4 py-12">
        <div class="w-full max-w-md">
            <div class="overflow-hidden rounded-2xl border border-slate-700/50 bg-white shadow-2xl">
                <div class="border-b border-slate-200 bg-slate-50 px-8 py-6 text-center">
                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-xl bg-accent-500 text-white">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <h1 class="text-xl font-bold text-slate-800">Admin Login</h1>
                    <p class="mt-1 text-sm text-slate-500">{{ config('app.name') }}</p>
                </div>

                <div class="p-8">
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                   class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-3 shadow-sm transition focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20"
                                   placeholder="admin@example.com">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                            <input type="password" name="password" id="password" required
                                   class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-3 shadow-sm transition focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20"
                                   placeholder="••••••••">
                        </div>

                        <label class="flex cursor-pointer items-center gap-2">
                            <input type="checkbox" name="remember"
                                   class="h-4 w-4 rounded border-slate-300 text-accent-600 focus:ring-accent-500">
                            <span class="text-sm text-slate-600">Remember me</span>
                        </label>

                        <button type="submit"
                                class="w-full rounded-xl bg-accent-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-accent-500 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2">
                            Sign in
                        </button>
                    </form>
                </div>
            </div>
            <p class="mt-6 text-center">
                <a href="{{ url('/') }}" class="text-sm text-slate-400 transition hover:text-white">← Back to store</a>
            </p>
        </div>
    </div>
@endsection
