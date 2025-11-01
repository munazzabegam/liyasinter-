    <!-- Global Navigation (Minimalist look) -->
    <header id="main-header" class="sticky top-0 z-50 bg-white transition-all duration-300 border-b border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-24">
            <!-- Logo -->
            <a href="#" class="text-3xl font-playfair font-bold uppercase" style="color: var(--color-primary);">Coffelo</a>

            <!-- Desktop Menu -->
            <nav class="hidden lg:flex space-x-10 text-lg font-medium">
                <a href="#home" class="text-neutral-800 hover:text-gray-500 transition duration-150">Home</a>
                <a href="#story" class="text-neutral-800 hover:text-gray-500 transition duration-150">About</a>
                <a href="#menu" class="text-neutral-800 hover:text-gray-500 transition duration-150">Menu</a>
                <a href="#signature" class="text-neutral-800 hover:text-gray-500 transition duration-150">Signature</a>
                <a href="#gallery" class="text-neutral-800 hover:text-gray-500 transition duration-150">Gallery</a>
                <a href="#contact" class="text-neutral-800 hover:text-gray-500 transition duration-150">Contact</a>
            </nav>

            <!-- CTA Button & Mobile Menu Button -->
            <div class="flex items-center space-x-4">
                <button class="hidden sm:inline-block bg-white border-2 border-neutral-800 hover:bg-neutral-800 hover:text-white text-neutral-800 py-3 px-8 rounded-full font-semibold text-sm transition duration-300">
                    Book a Table
                </button>
                <button id="mobile-menu-toggle" class="lg:hidden p-2 text-neutral-800 hover:text-gray-500 focus:outline-none" aria-label="Toggle Menu">
                    <!-- Hamburger Icon -->
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="lg:hidden hidden absolute w-full bg-white shadow-xl">
            <a href="#home" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">Home</a>
            <a href="#story" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">About</a>
            <a href="#menu" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">Menu</a>
            <a href="#signature" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">Signature</a>
            <a href="#gallery" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">Gallery</a>
            <a href="#contact" class="block py-3 px-8 text-neutral-800 hover:bg-gray-100 transition duration-150">Contact</a>
            <div class="p-4 border-t">
                 <button class="w-full bg-neutral-800 hover:bg-neutral-700 text-white py-3 rounded-lg font-semibold transition duration-300">
                    Order Online
                </button>
            </div>
        </div>
    </header>