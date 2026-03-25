@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<section class="relative border-b border-border bg-surface-light">
    <div class="container-default py-10 sm:py-12">
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-content-primary sm:text-4xl">Contact Us</h1>
        <p class="body mt-2 text-content-secondary">Get in touch with our team.</p>
    </div>
</section>

<div class="container-default py-12 sm:py-16">
    @if(session('success'))
        <div class="mb-8 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-8 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
            <ul class="list-disc space-y-1 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-10 lg:grid-cols-5 lg:gap-12">
        <div class="space-y-8 lg:col-span-2">
            <div class="rounded-lg border border-border bg-white p-6 shadow-card sm:p-8">
                <h2 class="heading-2 mb-6 text-content-primary">Contact Information</h2>
                <ul class="body space-y-5 text-content-secondary">
                    <li class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border bg-accent-50 text-accent-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </span>
                        <span>123 Auto Street, Motor City</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border bg-accent-50 text-accent-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        </span>
                        <a href="tel:+915551234567" class="link-hover font-medium text-content-primary">+91 555 123 4567</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border bg-accent-50 text-accent-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </span>
                        <a href="mailto:support@caraccessories.com" class="link-hover font-medium text-content-primary">support@caraccessories.com</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-border bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </span>
                        <a href="https://wa.me/915551234567" target="_blank" rel="noopener noreferrer" class="font-medium text-emerald-600 transition hover:text-accent-500">Chat on WhatsApp</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div class="rounded-lg border border-border bg-white p-6 shadow-card sm:p-8">
                <h2 class="heading-2 mb-6 text-content-primary">Send a message</h2>
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="body-sm mb-1.5 block font-medium text-content-primary">Name <span class="text-accent-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required class="input-field w-full" placeholder="Your name">
                        </div>
                        <div>
                            <label for="email" class="body-sm mb-1.5 block font-medium text-content-primary">Email <span class="text-accent-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input-field w-full" placeholder="your@email.com">
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="body-sm mb-1.5 block font-medium text-content-primary">Subject</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="input-field w-full" placeholder="Inquiry subject">
                    </div>
                    <div>
                        <label for="message" class="body-sm mb-1.5 block font-medium text-content-primary">Message <span class="text-accent-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required class="input-field w-full" placeholder="Your message">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary btn-lg">Send message</button>
                </form>
            </div>

            <div class="mt-10 overflow-hidden rounded-lg border border-border bg-white shadow-card">
                <div class="aspect-[16/10] w-full">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.362644793843!2d77.209!3d28.6139!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDM2JzUwLjAiTiA3N8KwMTInMzIuNCJF!5e0!3m2!1sen!2sin!4v1635000000000!5m2!1sen!2sin"
                        width="100%"
                        height="100%"
                        style="border:0; min-height: 280px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Store location">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
