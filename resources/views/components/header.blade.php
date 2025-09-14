    <header class="w-full bg-[rgb(250,248,246)]/95 backdrop-blur-sm border-b border-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-3 flex items-center 
        justify-between">
            <nav class="font-sans font-semibold hidden md:flex gap-6 text-sm">
                <a href="" class="text-foreground hover:text-primary transition-colors">Latest</a>
                <a href="" class="text-foreground hover:text-primary transition-colors">Pants</a>
                <a href="" class="text-foreground hover:text-primary transition-colors">Tops</a>
                <a href="" class="text-foreground hover:text-primary transition-colors">Dresses</a>
            </nav>
        <img src="{{asset('\images\588a6507d06f6719692a2d15.png')}}" alt="menu" id="menu-btn" class="md:hidden size-6">
        <a href="" class="text-3xl font-serif tracking-wider text-primary hover:opacity-80 transition-opacity">chica</a>
        <a href="{{route('cart')}}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="black" class="size-7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
            </svg>
        </a>
        </div>
        </header>
        <div id="menu" class="font-semibold font-sans text-center fixed top-16 left-0 w-full z-50 flex flex-col justify-center items-center gap-3 pt-3
    bg-white/70 backdrop-blur-sm shadow-md opacity-0 -translate-y-5 pointer-events-none transition-all duration-300 md:hidden">
            <a href="" class="border-b border-border w-full text-foreground hover:text-primary transition-colors pb-3">Latest</a>
            <a href="" class="border-b border-border w-full text-foreground hover:text-primary transition-colors pb-3">Pants</a>
            <a href="" class="border-b border-border w-full text-foreground hover:text-primary transition-colors pb-3">Tops</a>
            <a href="" class="border-b border-border w-full text-foreground hover:text-primary transition-colors pb-3">Dresses</a>
        </div>
        <main>
            @yield('content')
        </main>
    <script>
    const menuBtn = document.getElementById("menu-btn");
    const menu = document.getElementById("menu");

    menuBtn.addEventListener("click", function (e) {
        e.stopPropagation(); // prevent this click from triggering the document listener
        menu.classList.toggle("opacity-100");
        menu.classList.toggle("opacity-0");
        menu.classList.toggle("translate-y-0");
        menu.classList.toggle("-translate-y-5");
        menu.classList.toggle("pointer-events-auto");
    });


    document.addEventListener("click", function (e) {
        if (!menu.contains(e.target) && !menuBtn.contains(e.target)) {
            menu.classList.remove("opacity-100", "translate-y-0", "pointer-events-auto");
            menu.classList.add("opacity-0", "-translate-y-5");
        }
    });

    </script>