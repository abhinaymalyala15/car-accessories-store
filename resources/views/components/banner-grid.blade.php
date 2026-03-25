<section class="site-section border-border bg-white">
    <div class="site-section-inner-premium">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-8">
            @php
                $banners = [
                    ['route' => 'shop', 'img' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800', 'title' => 'Lamps & Light', 'sub' => 'Mega Sale – Up to 45% Off'],
                    ['route' => 'new-arrivals', 'img' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800', 'title' => 'New Arrivals', 'sub' => 'Ford Fiesta – Make Driving Fun Again!'],
                    ['route' => 'shop', 'img' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=800', 'title' => 'Combo Collection', 'sub' => 'Amazing Value – Premium Quality'],
                    ['route' => 'shop', 'img' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a?w=800', 'title' => 'BMW Series', 'sub' => 'From $9999 – Popular Car Available'],
                ];
            @endphp
            @foreach($banners as $b)
                <a
                    href="{{ route($b['route']) }}"
                    class="group relative flex h-[220px] flex-col justify-end overflow-hidden rounded-lg border border-border shadow-card transition duration-300 ease-smooth hover:-translate-y-1 hover:shadow-card-hover sm:h-[248px]"
                    data-aos="zoom-in"
                    data-aos-delay="{{ min($loop->index * 100, 300) }}"
                    data-aos-duration="700"
                >
                    <div
                        class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-700 ease-smooth will-change-transform group-hover:scale-105"
                        style="background-image:url('{{ $b['img'] }}')"
                    ></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/65 to-black/25 transition duration-500 ease-smooth group-hover:from-black group-hover:via-black/75"></div>
                    <div class="relative p-6 text-left sm:p-8 lg:p-9">
                        <h3 class="font-display text-xl font-bold tracking-tight text-white sm:text-2xl">{{ $b['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/80">{{ $b['sub'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 rounded-lg bg-accent-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition duration-300 ease-smooth group-hover:scale-[1.02] group-hover:bg-accent-600 sm:mt-6">Shop now <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
