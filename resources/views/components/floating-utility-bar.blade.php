<div class="fixed right-0 top-1/2 z-40 flex -translate-y-1/2 flex-col rounded-l-lg border border-border bg-white/95 shadow-card backdrop-blur-sm" aria-label="Quick actions">
    <a href="{{ route('contact') }}" class="flex items-center justify-center p-3 text-content-secondary transition duration-300 hover:bg-accent-500/10 hover:text-accent-500" title="Need Help?">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
    </a>
    <a href="{{ route('shop') }}" class="flex items-center justify-center p-3 text-content-primary transition duration-300 hover:bg-accent-50 hover:text-accent-500" title="Compare">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
    </a>
    <a href="{{ route('shop') }}" class="flex items-center justify-center p-3 text-content-primary transition duration-300 hover:bg-accent-50 hover:text-accent-500" title="Wishlist">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
    </a>
    <a href="{{ route('cart.index') }}" class="relative flex items-center justify-center p-3 text-content-primary transition duration-300 hover:bg-accent-50 hover:text-accent-500" title="Cart">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
        @if(cart_count() > 0)
            <span class="absolute right-1 top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-accent-500 text-[10px] font-bold text-white">{{ cart_count() }}</span>
        @endif
    </a>
    <button type="button" id="scroll-to-top" class="flex items-center justify-center rounded-b-lg border-t border-border p-3 text-accent-500 transition duration-300 ease-smooth hover:bg-accent-50 hover:text-accent-600" title="Back to top" aria-label="Scroll to top">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
    </button>
</div>
<script>
(function(){var b=document.getElementById('scroll-to-top');if(b)b.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});})();
</script>
