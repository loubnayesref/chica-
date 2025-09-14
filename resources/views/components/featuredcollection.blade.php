@php
$collections = [
    [
        'id' => 1,
        'title' => 'Autumn Is Coming',
        'description' => 'Timeless pieces for the modern wardrobe',
        'image' => 'images/navy blue sweater.png',
        'category' => 'Essentials'
    ],
    [
        'id' => 2,
        'title' => 'Summer Is Here!',
        'description' => 'Your summer wardrobe for 2025',
        'image' => 'images/robe a carrou.png',
        'category' => 'Evening'
    ]
];
@endphp

<section class="font-sans py-20 bg-muted/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-serif text-primary mb-6">
                Collections
            </h2>
            <p class="font-semibold text-lg text-[#3d2f2a]/80 max-w-2xl mx-auto">
                Discover our carefully curated collections, each designed to elevate your personal style with timeless sophistication.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
            @foreach($collections as $collection)
                <div class="group overflow-hidden border-0 shadow-lg hover:shadow-xl transition-all duration-500 rounded-xl">
                    <div class="relative aspect-[4/5] overflow-hidden">
                        <img src="{{ asset($collection['image']) }}" alt="{{ $collection['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        
                        {{-- Category tag --}}
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 backdrop-blur-sm text-primary px-3 py-1 rounded-full text-sm font-medium">
                                {{ $collection['category'] }}
                            </span>
                        </div>

                        {{-- Content overlay --}}
                        <div class="absolute bottom-0 left-0 right-0 p-8">
                            <div class="space-y-4">
                                <div>
                                    <h3 class="text-2xl text-white mb-2">{{ $collection['title'] }}</h3>
                                    <p class="text-white/80 text-lg">{{ $collection['description'] }}</p>
                                </div>
                                
                                <a href="/collections/{{ strtolower(str_replace(' ', '-', $collection['title'])) }}" 
                                   class="inline-block bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/80 hover:text-[#8b4513] transition-all duration-300 px-6 py-3 rounded-lg">
                                    Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-16">
            <a href="/collections" class="border border-[#8b4513] text-[#8b4513] hover:bg-[#8b4513] hover:text-white px-8 py-3 text-lg font-medium tracking-wider rounded-lg transition-all duration-300 hover:scale-105">
                View All Collections
            </a>
        </div>
    </div>
</section>
