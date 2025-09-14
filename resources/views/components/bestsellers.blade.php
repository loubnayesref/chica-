@php
use App\Helpers\ProductData;

$products = array_filter(ProductData::getProducts(), fn($product) => isset($product['badge']) && $product['badge'] === 'Bestseller');
@endphp

<section class="font-sans py-20 bg-[rgb(250,248,246)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-serif text-4xl md:text-5xl text-primary mb-6">Bestsellers</h2>
            <p class="text-lg text-[#3d2f2a]/80 font-semibold max-w-2xl mx-auto">
                Discover the pieces our customers love most. These carefully selected favorites embody the chic aesthetic of timeless elegance.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 px-2 lg:px-9">
            @foreach ($products as $product)
            <a href="{{ route('product.show', $product['id']) }}" class="group overflow-hidden border-0 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 cursor-pointer">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        <img src="{{ Str::startsWith($product['image'], 'http') ? $product['image'] : asset($product['image']) }}" 
                             alt="{{ $product['name'] }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                        {{-- Badge --}}
                        @if(isset($product['badge']))
                            <div class="absolute top-4 left-4">
                                <span class="px-2 py-1 rounded text-sm 
                                    {{ $product['badge'] === 'Sale' 
                                        ? 'bg-[var(--brand-burgundy)] text-white' 
                                        : 'bg-white/90 text-xs rounded-lg backdrop-blur-sm text-primary' }}">
                                    {{ $product['badge'] }}
                                </span>
                            </div>
                        @endif

                        {{-- Wishlist button --}}
                        <button class="absolute top-4 right-4 bg-background/80 backdrop-blur-sm hover:bg-background opacity-0 group-hover:opacity-100 transition-all duration-300 p-2 rounded" onclick="event.stopPropagation()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 010 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>

                        {{-- Quick add to cart --}}
                        <button class="text-sm py-0.5 absolute bottom-4 left-3 right-4 w-[3/4] bg-white/90 backdrop-blur-sm text-[#8b4513] hover:bg-[#8b4513] hover:text-white border border-[#8b4513] opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 p-2 rounded-lg" onclick="event.stopPropagation()">
                            View Item
                        </button>
                    </div>

                    <div class="p-6">
                        <div class="space-y-2">
                            <h3 class="font-medium text-foreground">{{ $product['name'] }}</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-medium text-primary">{{ $product['price'] }} DA</span>
                                @if (isset($product['originalPrice']))
                                    <span class="text-sm text-muted-foreground line-through">{{ $product['originalPrice'] }} DA</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

