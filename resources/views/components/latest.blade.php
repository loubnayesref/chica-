@php
use App\Helpers\ProductData;

$latestArrivals = array_filter(ProductData::getProducts(), fn($product) => isset($product['isNew']) && $product['isNew'] === true);
@endphp

<section class="py-20 bg-background font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="flex items-center justify-center gap-2 mb-4">
                {{-- Sparkles Icon Left --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3L8.25 7.5H3l4.125 3-1.5 4.5L9.75 12l4.125 3-1.5-4.5L16.5 7.5h-5.25L9.75 3z"/>
                </svg>
                <h2 class="text-4xl md:text-5xl font-serif text-primary">Latest Arrivals</h2>
                {{-- Sparkles Icon Right --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3L8.25 7.5H3l4.125 3-1.5 4.5L9.75 12l4.125 3-1.5-4.5L16.5 7.5h-5.25L9.75 3z"/>
                </svg>
            </div>
            <p class="text-lg text-[#3d2f2a]/80 font-semibold max-w-2xl mx-auto text-[#3d2f2a]">
                Fresh arrivals that capture the essence of contemporary elegance. Be the first to discover our newest additions.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-8 px-2 lg:px-9">
            @foreach ($latestArrivals as $product)
                <a href="{{ route('product.show', $product['id']) }}" class="rounded-xl group overflow-hidden border-0 shadow-lg hover:shadow-xl transition-all duration-500 cursor-pointer">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img src="{{ Str::startsWith($product['image'], 'http') ? $product['image'] : asset($product['image']) }}" 
                             alt="{{ $product['name'] }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                        {{-- New Badge --}}
                        @if (!empty($product['isNew']))
                            <div class="absolute top-4 left-4">
                                <span class="bg-primary text-white animate-pulse px-3 py-1 rounded-lg text-xs flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3L8.25 7.5H3l4.125 3-1.5 4.5L9.75 12l4.125 3-1.5-4.5L16.5 7.5h-5.25L9.75 3z"/>
                                    </svg>
                                    New
                                </span>
                            </div>
                        @endif

                        {{-- Wishlist Button --}}
                        <button class="absolute top-4 right-4 bg-background/80 backdrop-blur-sm hover:bg-background opacity-0 group-hover:opacity-100 transition-all duration-300 p-2 rounded" onclick="event.stopPropagation()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 010 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>

                        {{-- Quick Add to Cart --}}
                        <button class="text-sm py-0.5 absolute bottom-4 left-3 right-4 w-[3/4] bg-white/90 backdrop-blur-sm text-[#8b4513] hover:bg-[#8b4513] hover:text-white border border-[#8b4513] opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 px-2 py-2 rounded-lg" onclick="event.stopPropagation()">
                            View Item
                        </button>
                    </div>

                    <div class="p-6">
                        <div class="space-y-2">
                            <h3 class="font-medium text-foreground">{{ $product['name'] }}</h3>
                            <span class="text-lg font-medium text-primary">{{ $product['price'] }} DA</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-16">
            <a href="#" class="inline-flex items-center bg-primary hover:bg-#8b4513/90 text-white px-3 py-3 text-lg font-medium tracking-wider transition-all duration-300 hover:scale-105 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3L8.25 7.5H3l4.125 3-1.5 4.5L9.75 12l4.125 3-1.5-4.5L16.5 7.5h-5.25L9.75 3z"/>
                </svg>
                Shop New Arrivals
            </a>
        </div>
    </div>
</section>
