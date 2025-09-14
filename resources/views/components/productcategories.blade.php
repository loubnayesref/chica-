@php
    use App\Helpers\ProductData;

    // Define category labels and their corresponding keys
    $categoryMap = [
        'Pants' => 'pants',
        'Tops' => 'tops',
        'Dresses' => 'dresses'
    ];

    // Fetch categories with products from ProductData
    $categories = [];
    foreach ($categoryMap as $label => $key) {
        $categories[$label] = ProductData::getProductsByCategory($key);
    }
@endphp

<section class="font-sans py-20 bg-[rgb(250,248,246)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-serif text-primary mb-6">
                Shop by Category
            </h2>
            <p class="text-lg text-[#3d2f2a]/80 font-semibold max-w-2xl mx-auto">
                Explore our thoughtfully curated collections designed to complement your lifestyle with elegant simplicity.
            </p>
        </div>

        <div class="space-y-20">
            @foreach($categories as $category => $products)
                @if(count($products) > 0)
                    <div class="space-y-8">
                        <div class="flex items-center justify-between">
                            <h3 class="text-3xl font-serif text-primary">{{ $category }}</h3>
                            <div class="flex items-center gap-4">
                                <a href="/category/{{ strtolower($category) }}" class="flex justify-center bg-white/80 items-center text-sm text-center font-semibold border border-[#8b4513] text-[#8b4513] px-3 py-1.5 rounded-lg hover:bg-[#8b4513] hover:text-white transition-all duration-300">
                                    View All {{ $category }}
                                </a>
                                <div class="flex gap-2">
                                    <button class="flex align-center justify-center font-semibold prev-btn border border-[#8b4513] text-[#8b4513] px-3 py-1 text-center bg-white/80 rounded-lg hover:bg-[#8b4513] hover:text-white">
                                        <
                                    </button>
                                    <button class="font-semibold next-btn border border-[#8b4513] text-[#8b4513] px-3 py-1 rounded-lg hover:bg-[#8b4513] bg-white/80 hover:text-white">
                                        >
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-container overflow-hidden relative">
                            <div class="carousel flex items-stretch transition-transform duration-500 ease-in-out pb-3">
                                @foreach($products as $product)
                                <a href="{{ route('product.show', $product['id']) }}" class="carousel-item h-full flex flex-col flex-shrink-0 px-2" style="width: 33.3333%;">
                                        <div class="rounded-xl group overflow-hidden border-0 shadow-lg hover:shadow-xl transition-all duration-500 cursor-pointer h-full flex flex-col">
                                            <div class="relative aspect-[3/4] overflow-hidden flex-shrink-0">
                                                {{-- Product Image --}}
                                                <img src="{{ Str::startsWith($product['image'], 'http') ? $product['image'] : asset($product['image']) }}"
                                                     alt="{{ $product['name'] }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                                                {{-- Wishlist Button --}}
                                                <button class="absolute top-4 right-4 bg-white/80 backdrop-blur-sm hover:bg-white p-2 rounded opacity-0 group-hover:opacity-100 transition">
                                                    ❤
                                                </button>

                                                {{-- Quick Add to Cart --}}
                                                <button class="text-sm py-0.5 absolute bottom-4 left-3 right-4 w-[3/4] bg-white/90 backdrop-blur-sm text-[#8b4513] hover:bg-[#8b4513] hover:text-white border border-[#8b4513] opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 px-2 py-2 rounded-lg" onclick="event.stopPropagation()">
                                                    View Item
                                                </button>
                                            </div>
                                            <div class="p-6 flex-1 flex flex-col justify-between">
                                                <h4 class="font-medium">{{ $product['name'] }}</h4>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-lg font-medium text-primary">{{ $product['price'] }} DA</span>
                                                    @if(isset($product['originalPrice']))
                                                        <span class="text-sm text-muted-foreground line-through">{{ $product['originalPrice'] }} DA</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.carousel-container').forEach((container, index) => {
    const carousel = container.querySelector('.carousel');
    const prevBtn = container.parentElement.querySelector('.prev-btn');
    const nextBtn = container.parentElement.querySelector('.next-btn');
    const items = carousel.querySelectorAll('.carousel-item');
    
    let currentIndex = 0;
    let itemsPerView = window.innerWidth < 640 ? 2 : 3;
    const updateTransform = () => {
        const width = 100 / itemsPerView;
        items.forEach(item => item.style.width = `${width}%`);
        carousel.style.transform = `translateX(-${currentIndex * (100 / itemsPerView)}%)`;
    };

    updateTransform();
    window.addEventListener('resize', () => {
        itemsPerView = window.innerWidth < 640 ? 2 : 3;
        updateTransform();
    });

    prevBtn.addEventListener('click', () => {
        currentIndex = Math.max(currentIndex - 1, 0);
        updateTransform();
    });

    nextBtn.addEventListener('click', () => {
        currentIndex = Math.min(currentIndex + 1, items.length - itemsPerView);
        updateTransform();
    });
});
function setEqualHeights() {
    document.querySelectorAll('.carousel').forEach(carousel => {
        let maxHeight = 0;
        const items = carousel.querySelectorAll('.carousel-item > div'); // The card div
        items.forEach(item => {
            item.style.height = 'auto';
            if (item.offsetHeight > maxHeight) {
                maxHeight = item.offsetHeight;
            }
        });
        items.forEach(item => item.style.height = maxHeight + 'px');
    });
}

window.addEventListener('load', setEqualHeights);
window.addEventListener('resize', setEqualHeights);
</script>


