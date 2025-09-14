<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['name'] }} | Clothing Brand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[rgb(250,248,246)] text-foreground">

@include('components.header')

<div class="font-sans min-h-screen">
    {{-- Header --}}
    <div class="bg-background border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class=" font-semibold flex items-center gap-2 text-primary">
                        ← Back to Home
                    </a>
                    <a href="{{ route('category.show', strtolower($product['category'])) }}" class="font-semibold text-[#3d2f2a]/70 hover:text-[#3d2f2a]">
                        {{ ucfirst($product['category']) }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid lg:grid-cols-2 gap-12">
            {{-- Product Images --}}
            <div class="space-y-4">
                {{-- Main Image --}}
                <div class="relative aspect-[3/4] bg-muted rounded-lg overflow-hidden">
                    <img id="mainImage" src="{{ asset($product['images'][0] ?? $product['image']) }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover">

                    {{-- Navigation Arrows --}}
                    @if(count($product['images']) > 1)
                        <button id="prevBtn" class="font-semibold absolute left-4 top-1/2 -translate-y-1/2 cursor-pointer bg-[#faf8f6]/80 backdrop-blur-sm p-2 rounded hover:bg-[#faf8f6]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M15 18l-6-6 6-6"/></svg>
                        </button>
                        <button id="nextBtn" class="font-semibold absolute right-4 top-1/2 -translate-y-1/2 bg-[#faf8f6]/80 cursor-pointer backdrop-blur-sm p-2 rounded hover:bg-[#faf8f6]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M9 6l6 6-6 6"/></svg>
                        </button>
                    @endif

                    {{-- Badges --}}
                    @if(!empty($product['isNew']) || !empty($product['badge']))
                        <div class="absolute top-4 left-4 space-y-2">
                            @if(!empty($product['isNew']))
                                <span class="bg-primary text-white px-2 py-1 rounded text-xs">New</span>
                            @endif
                            @if(!empty($product['badge']))
                                <span class="px-2 py-1 rounded text-xs {{ $product['badge'] === 'Sale' ? 'bg-red-600 text-white' : 'bg-[#faf8f6]/90 text-primary' }}">
                                    {{ $product['badge'] }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if(count($product['images']) > 1)
                    <div class="flex gap-2 overflow-x-auto">
                        @foreach($product['images'] as $index => $image)
                            <button class="thumbnail w-20 h-20 rounded-lg overflow-hidden border-2 transition {{ $index === 0 ? 'border-primary' : 'border-transparent' }}" onclick="changeImage('{{ asset($image) }}', this)">
                                <img src="{{ asset($image) }}" alt="Thumbnail {{ $index+1 }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="space-y-6">
                <div class="border-b border-border pb-3">
                    <h1 class="text-3xl font-serif text-primary mb-2">{{ $product['name'] }}</h1>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl font-medium text-primary">{{ number_format($product['price'], 0, ',', ' ') }} DA</span>
                        @if(isset($product['originalPrice']))
                            <span class="text-lg text-muted-foreground line-through">{{ number_format($product['originalPrice'], 0, ',', ' ') }} DA</span>
                        @endif
                    </div>
                </div>

                {{-- Size Selection --}}
                @if(!empty($product['size']))
                    <div class="space-y-4 border-b border-border pb-4">
                        <div class="flex items-center justify-between">
                            <label class="text-base font-medium">Size</label>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product['size'] as $size)
                                <button type="button" onclick="selectSize('{{ $size }}', this)" class="size-btn px-4 font-semibold cursor-pointer text-sm py-1 border border-[#e0d4c7] transition-all duration-300 rounded-lg hover:border-[#8b4513]">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Quantity --}}
                <div class="flex items-center gap-5">
                    <label class="text-base font-medium">Quantity</label>
                    <div class="flex items-center border border-border rounded-lg">
                        <button onclick="updateQuantity(-1)" class="hover:bg-[#8b4513]/40 rounded-lg px-3 py-1">-</button>
                        <span id="quantity" class="px-4 ">1</span>
                        <button onclick="updateQuantity(1)" class="hover:bg-[#8b4513]/40 rounded-lg px-3 py-1">+</button>
                    </div>
                </div>
        

                {{-- Actions --}}
                <div class="flex gap-4 border-b border-border pb-5">
                    <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST" class="flex-1">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                    <input type="hidden" name="name" value="{{ $product['name'] }}">
                    <input type="hidden" name="price" value="{{ $product['price'] }}">
                    <input type="hidden" name="size" id="sizeInput">
                    <input type="hidden" name="quantity" id="quantityInput">
                    <input type="hidden" name="total_price" id="totalPriceInput">

                    <button type="submit" class="w-full bg-[#8b4513] text-white cursor-pointer px-6 py-3 rounded hover:bg-[#8b4513]/95 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>Add To Cart</p>
                    </button>
                    </form>

                    
                </div>

                {{-- Features Section --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center text-sm">
                    <div class="p-3 border border-border rounded-lg  flex flex-row justify-center items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-[#8b4513]">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        <div class="flex flex-col justify-center items-start"> 
                            <p class="font-medium">Free Shipping</p>
                            <p class="text-muted-foreground text-xs">Orders over 13000 DA</p>
                        </div>
                    </div>

                    <div class="p-3 border border-border rounded-lg  flex flex-row justify-center items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-[#8b4513]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <div class="flex flex-col justify-center items-start"> 
                            <p class="font-medium">Easy return</p>
                            <p class="text-muted-foreground text-xs">No more than 2 days</p>
                        </div>
                    </div>

                    <div class="p-3 border border-border rounded-lg  flex flex-row justify-center items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 [#8b4513]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                        <div>
                            <p class="font-medium">Secure Payment</p>
                            <p class="text-muted-foreground text-xs">Pay on delivery</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.footer')

{{-- Scripts --}}
<script>
let selectedSize = '';
let quantity = 1;
let currentIndex = 0;
const images = @json($product['images'] ?? [$product['image']]);

function changeImage(src, btn) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumbnail').forEach(el => el.classList.remove('border-primary'));
    btn.classList.add('border-primary');
}

document.getElementById('prevBtn')?.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    changeImage(images[currentIndex], document.querySelectorAll('.thumbnail')[currentIndex]);
});

document.getElementById('nextBtn')?.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % images.length;
    changeImage(images[currentIndex], document.querySelectorAll('.thumbnail')[currentIndex]);
});

const price = {{ $product['price'] }};

function selectSize(size, button) {
    selectedSize = size;
    document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('bg-primary', 'text-white'));
    button.classList.add('bg-primary', 'text-white');
}

function updateQuantity(change) {
    quantity = Math.max(1, quantity + change);
    document.getElementById('quantity').innerText = quantity;
}

// Handle Add to Cart Form
document.getElementById('addToCartForm').addEventListener('submit', function (e) {
    if (!selectedSize) {
        e.preventDefault();
        alert('Please select a size');
        return;
    }

    // Fill hidden inputs before submitting
    document.getElementById('sizeInput').value = selectedSize;
    document.getElementById('quantityInput').value = quantity;
    document.getElementById('totalPriceInput').value = price * quantity;
});
</script>

</body>
</html>
