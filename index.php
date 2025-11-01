<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffelo - Modern Cafe & Roastery</title>
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

</head>
<body class="text-neutral-800">


    <main>
        <!-- 1. Hero Section - BIG TYPOGRAPHY & Scroll Prompt -->
        <section id="home" class="hero-bg h-[90vh] min-h-[700px] flex items-center justify-center text-white relative">
            <div class="absolute inset-0 bg-neutral-900 bg-opacity-40"></div>
            <div class="container mx-auto px-4 text-center z-10 animate-on-scroll">
                <p class="text-xl sm:text-2xl font-medium mb-4 tracking-widest uppercase" style="color: var(--color-secondary);">Artisan Roasts, Modern Comfort</p>
                <!-- H1 size remains maximum, now uppercase via CSS -->
                <h1 class="font-playfair text-6xl sm:text-8xl lg:text-9xl font-bold leading-none mb-10 text-white">
                    <span class="block">THE ESSENCE</span>
                    <span class="block">OF COFFEE</span>
                </h1>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="#menu" class="bg-neutral-800 hover:bg-neutral-900 text-white font-semibold py-3 px-10 rounded-full transition duration-300 shadow-xl transform hover:scale-[1.05]">
                        View Full Menu
                    </a>
                    <a href="#contact" class="bg-white hover:bg-gray-100 text-neutral-800 font-semibold py-3 px-10 rounded-full transition duration-300 shadow-xl transform hover:scale-[1.05]">
                        Visit Our Cafe
                    </a>
                </div>
            </div>
            
            <!-- Scroll Down Indicator (Minimalist) -->
            <a href="#marquee" class="absolute bottom-10 animate-bounce text-white z-10 p-2 rounded-full border border-white hover:bg-white hover:text-neutral-800 transition duration-300" aria-label="Scroll Down">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
        </section>

        <!-- 2. Animated Text Scroll (Marquee) - Now a prominent divider -->
        <section id="marquee" class="marquee-wrapper animate-on-scroll">
            <div class="marquee-container">
                <p class="marquee-text">
                    &bull; COFFELO ROASTERS &bull; HAND CRAFTED &bull; SUSTAINABLY SOURCED &bull; COFFELO ROASTERS &bull; HAND CRAFTED &bull; SUSTAINABLY SOURCED &bull;
                </p>
            </div>
        </section>
        
        <!-- 3. Our Story / About Us Section (Reversed Layout) -->
        <section id="story" class="section-padding bg-neutral-50">
            <div class="container mx-auto px-4 lg:flex flex-row-reverse items-center gap-16">
                 <!-- Image on the right (first on mobile) -->
                <div class="lg:w-1/2 mb-10 lg:mb-0 animate-on-scroll">
                    <img src="https://placehold.co/800x600/8b5d3c/f7f7f7?text=Artisan+Roasting" alt="Barista roasting coffee" class="rounded-lg shadow-xl w-full h-auto object-cover border-4 border-white">
                </div>
                <!-- Content on the left (on desktop) -->
                <div class="lg:w-1/2">
                    <p class="text-sm uppercase tracking-widest font-semibold mb-3 animate-on-scroll" style="color: var(--color-secondary);">Our Founding</p>
                    <!-- H2 now uses hollow text -->
                    <h2 class="font-playfair text-5xl sm:text-6xl lg:text-7xl font-bold mb-8 animate-on-scroll text-hollow" style="color: var(--color-primary);">
                        Crafting Coffee, <br> Building Community
                    </h2>
                    <p class="text-gray-700 mb-6 text-lg leading-relaxed animate-on-scroll" style="transition-delay: 0.1s;">
                        Coffelo was founded on the principle that exceptional coffee should be accessible and enjoyed in a thoughtfully designed space. Our commitment is to the craft, the community, and the connection shared over a perfect cup.
                    </p>
                    <p class="text-gray-700 mb-8 leading-relaxed animate-on-scroll" style="transition-delay: 0.2s;">
                        We spent years perfecting our roast profiles, balancing tradition with innovation. This dedication ensures that whether you order a classic espresso or a modern cold brew, the experience is always world-class.
                    </p>
                    <a href="#gallery" class="inline-block bg-neutral-800 hover:bg-neutral-900 text-white py-3 px-8 rounded-full font-semibold transition duration-300 animate-on-scroll" style="transition-delay: 0.3s;">
                        Meet The Team
                    </a>
                </div>
            </div>
        </section>

        <!-- 4. NEW: Signature Offering - Asymmetrical Split -->
        <section id="signature" class="bg-white">
            <div class="lg:flex lg:min-h-[70vh]">
                <!-- Text Column (1/3 width on desktop) -->
                <div class="lg:w-1/3 p-10 md:p-16 lg:p-20 flex flex-col justify-center animate-on-scroll">
                    <p class="text-sm uppercase tracking-widest font-semibold mb-3" style="color: var(--color-secondary);">Our Masterpiece</p>
                     <!-- H2 now uses hollow text -->
                    <h2 class="font-playfair text-5xl lg:text-6xl font-bold mb-6 text-hollow" style="color: var(--color-primary);">
                        The Coffelo Signature Blend
                    </h2>
                    <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                        A medium roast blend featuring beans from Brazil and Colombia. Perfect harmony of dark chocolate, toasted nuts, and a subtle caramel finish. Available daily.
                    </p>
                    <ul class="space-y-3 text-gray-700 mb-8">
                        <li class="flex items-center space-x-2">
                            <span style="color: var(--color-secondary);">✓</span> <span>Certified Sustainable Sourcing</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span style="color: var(--color-secondary);">✓</span> <span>Roasted Weekly In-House</span>
                        </li>
                    </ul>
                    <a href="#menu" class="text-neutral-800 hover:text-gray-500 font-semibold transition duration-300 flex items-center space-x-2">
                        <span>Explore our Roast Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <!-- Image Column (2/3 width on desktop) - Full Bleed -->
                <div class="lg:w-2/3 min-h-[400px] lg:min-h-full bg-cover bg-center bg-gray-300 animate-on-scroll delay-200" style="background-image: url('https://placehold.co/1200x800/262626/f7f7f7?text=Signature+Coffee+Bag');">
                </div>
            </div>
        </section>

        <!-- 5. Expanded Menu Section (High-Contrast Pricing List) -->
        <section id="menu" class="section-padding bg-cream">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm uppercase tracking-widest font-semibold mb-3 animate-on-scroll" style="color: var(--color-secondary);">Our Offerings</p>
                 <!-- H2 now uses hollow text -->
                <h2 class="font-playfair text-5xl sm:text-6xl lg:text-7xl font-bold mb-20 animate-on-scroll text-hollow" style="color: var(--color-primary);">
                    The Menu: Brewed Perfection
                </h2>
                
                <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-x-16 gap-y-10 text-left">
                    
                    <!-- Menu Column 1: Coffee -->
                    <div class="space-y-8">
                        <!-- H3 (Sub-heading) now uppercase via CSS -->
                        <h3 class="text-3xl font-playfair font-bold mb-4 border-b pb-2 border-neutral-200 animate-on-scroll" style="color: var(--color-primary);">Classic Brews</h3>
                        <!-- Item 1 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.1s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Espresso Shot</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$4.00</span>
                            </div>
                            <p class="text-gray-600 text-sm">Rich, concentrated shot of our house blend.</p>
                        </div>
                        <!-- Item 2 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.2s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Flat White</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$5.50</span>
                            </div>
                            <p class="text-gray-600 text-sm">Velvety milk steamed to perfection with a double shot.</p>
                        </div>
                        <!-- Item 3 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.3s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Pour-Over (V60)</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$6.00</span>
                            </div>
                            <p class="text-gray-600 text-sm">Single-origin beans, expertly brewed for clarity.</p>
                        </div>
                    </div>

                    <!-- Menu Column 2: Pastries -->
                    <div class="space-y-8 mt-10 lg:mt-0">
                        <!-- H3 (Sub-heading) now uppercase via CSS -->
                        <h3 class="text-3xl font-playfair font-bold mb-4 border-b pb-2 border-neutral-200 animate-on-scroll" style="color: var(--color-primary);">Fresh Pastries</h3>
                         <!-- Item 4 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.1s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Almond Croissant</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$4.50</span>
                            </div>
                            <p class="text-gray-600 text-sm">Flaky pastry filled with rich almond frangipane.</p>
                        </div>
                        <!-- Item 5 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.2s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Cinnamon Roll</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$5.00</span>
                            </div>
                            <p class="text-gray-600 text-sm">Warm, sticky roll with a hint of orange zest.</p>
                        </div>
                        <!-- Item 6 -->
                        <div class="animate-on-scroll" style="transition-delay: 0.3s;">
                            <div class="flex justify-between items-end mb-1 border-b border-dashed border-gray-300 pb-1">
                                <h4 class="text-xl font-semibold">Lemon Poppy Muffin</h4>
                                <span class="text-2xl font-playfair font-bold" style="color: var(--color-secondary);">$3.75</span>
                            </div>
                            <p class="text-gray-600 text-sm">Light and airy, perfect for a quick breakfast.</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="mt-20 inline-block bg-neutral-800 hover:bg-neutral-900 text-white font-semibold py-4 px-12 rounded-full text-lg transition duration-300 shadow-xl transform hover:scale-[1.05] animate-on-scroll">
                    Order Ahead for Pickup
                </a>
            </div>
        </section>
        
        <!-- 6. Feature / Why Choose Us Section (Re-positioned) -->
        <section class="section-padding bg-white">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm uppercase tracking-widest font-semibold mb-3 animate-on-scroll" style="color: var(--color-secondary);">Discover Our Difference</p>
                 <!-- H2 now uses hollow text -->
                <h2 class="font-playfair text-5xl sm:text-6xl lg:text-7xl font-bold mb-20 animate-on-scroll text-hollow" style="color: var(--color-primary);">
                    Uncompromising Quality
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <!-- Feature 1: Quality -->
                    <div class="p-6 rounded-xl animate-on-scroll" style="transition-delay: 0.1s;">
                        <span class="text-5xl mb-6 inline-block" style="color: var(--color-secondary);">☕</span>
                        <h3 class="text-2xl font-semibold mb-2" style="color: var(--color-primary);">Single Origin</h3>
                        <!-- Description uses transparent/ghosted text -->
                        <p class="text-gray-600 text-ghosted">Sourced directly from the world's most renowned and sustainable coffee farms.</p>
                    </div>
                    <!-- Feature 2: Expertise -->
                    <div class="p-6 rounded-xl animate-on-scroll" style="transition-delay: 0.2s;">
                        <span class="text-5xl mb-6 inline-block" style="color: var(--color-secondary);">🔥</span>
                        <h3 class="text-2xl font-semibold mb-2" style="color: var(--color-primary);">Artisan Roasting</h3>
                        <!-- Description uses transparent/ghosted text -->
                        <p class="text-gray-600 text-ghosted">Hand-roasted in small batches to unlock the peak flavor profile of every bean.</p>
                    </div>
                    <!-- Feature 3: Ambiance -->
                    <div class="p-6 rounded-xl animate-on-scroll" style="transition-delay: 0.3s;">
                        <span class="text-5xl mb-6 inline-block" style="color: var(--color-secondary);">🌿</span>
                        <h3 class="text-2xl font-semibold mb-2" style="color: var(--color-primary);">Freshness Guaranteed</h3>
                        <!-- Description uses transparent/ghosted text -->
                        <p class="text-gray-600 text-ghosted">We grind and brew on demand, ensuring your cup is always at its absolute freshest.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Text Carousel (Specials Section) -->
        <section id="specials" class="py-24 bg-white border-b border-t border-neutral-200">
            <div class="container mx-auto px-4 text-center max-w-4xl">
                <p class="text-xl uppercase tracking-widest font-semibold mb-6 animate-on-scroll" style="color: var(--color-secondary);">Featured Today</p>
                <div id="carousel-content" class="relative h-40 flex items-center justify-center overflow-hidden">
                    <!-- Carousel Slide 1 -->
                    <div class="carousel-slide opacity-0 absolute w-full px-4" data-slide="0">
                        <!-- H3 text is kept solid for high readability on the carousel -->
                        <h3 class="text-5xl lg:text-6xl font-playfair font-bold mb-3 leading-snug" style="color: var(--color-primary);">
                            Summer Iced Latte Special
                        </h3>
                        <p class="text-lg text-gray-700">A refreshing blend of coconut milk and single-origin Kenyan espresso. Must try!</p>
                    </div>
                    <!-- Carousel Slide 2 -->
                    <div class="carousel-slide opacity-0 hidden absolute w-full px-4" data-slide="1">
                         <!-- H3 text is kept solid for high readability on the carousel -->
                         <h3 class="text-5xl lg:text-6xl font-playfair font-bold mb-3 leading-snug" style="color: var(--color-primary);">
                            Introducing Our New Ethiopia Yirgacheffe Roast
                        </h3>
                        <p class="text-lg text-gray-700">Notes of jasmine, citrus, and stone fruit. Available in store and online.</p>
                    </div>
                    <!-- Carousel Slide 3 -->
                    <div class="carousel-slide opacity-0 hidden absolute w-full px-4" data-slide="2">
                         <!-- H3 text is kept solid for high readability on the carousel -->
                         <h3 class="text-5xl lg:text-6xl font-playfair font-bold mb-3 leading-snug" style="color: var(--color-primary);">
                            Weekend Only: Dark Chocolate Scones
                        </h3>
                        <p class="text-lg text-gray-700">Rich, buttery scones baked with 70% dark cocoa—perfect with a black coffee.</p>
                    </div>
                </div>
                <!-- Navigation Dots container (Generated by JS) -->
                <div id="carousel-dots" class="flex justify-center space-x-2 mt-8 animate-on-scroll">
                    <!-- Dots will be inserted here by JavaScript -->
                </div>
            </div>
        </section>

        <!-- 8. Quote Banner (Full Bleed Dark) -->
        <section class="py-24 bg-neutral-800 text-white">
            <div class="container mx-auto px-4 text-center max-w-5xl animate-on-scroll">
                <p class="text-xl uppercase tracking-widest font-semibold mb-6" style="color: var(--color-secondary);">A Quote to Savor</p>
                 <!-- Quote text uses hollow effect for visual drama -->
                <p class="text-5xl lg:text-6xl font-playfair italic mb-8 leading-snug text-hollow text-white" style="-webkit-text-stroke: 1.5px white; -webkit-text-fill-color: transparent;">
                    “Life starts after coffee.”
                </p>
                <p class="text-lg font-medium text-gray-300">— Unnamed Coffee Philosopher</p>
            </div>
        </section>

        <!-- 9. Gallery Section (Refined Grid with subtle hover) -->
        <section id="gallery" class="section-padding bg-neutral-50">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm uppercase tracking-widest font-semibold mb-3 animate-on-scroll" style="color: var(--color-secondary);">Visual Experience</p>
                 <!-- H2 now uses hollow text -->
                <h2 class="font-playfair text-5xl sm:text-6xl lg:text-7xl font-bold mb-16 animate-on-scroll text-hollow" style="color: var(--color-primary);">
                    Our Thoughtful Space
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="relative overflow-hidden rounded-lg shadow-lg animate-on-scroll" style="transition-delay: 0.1s;">
                        <img src="https://placehold.co/400x400/8b5d3c/f7f7f7?text=Minimalist+Seating" class="w-full h-full aspect-square object-cover transition duration-500 group-hover:scale-105" alt="Minimalist Cafe Seating">
                    </div>
                    <div class="relative overflow-hidden rounded-lg shadow-lg animate-on-scroll" style="transition-delay: 0.2s;">
                        <img src="https://placehold.co/400x400/262626/f7f7f7?text=Espresso+Machine" class="w-full h-full aspect-square object-cover transition duration-500 group-hover:scale-105" alt="High-End Espresso Machine">
                    </div>
                    <div class="relative overflow-hidden rounded-lg shadow-lg animate-on-scroll" style="transition-delay: 0.3s;">
                        <img src="https://placehold.co/400x400/8b5d3c/f7f7f7?text=Coffee+On+Table" class="w-full h-full aspect-square object-cover transition duration-500 group-hover:scale-105" alt="Coffee cup and book on table">
                    </div>
                    <div class="relative overflow-hidden rounded-lg shadow-lg animate-on-scroll" style="transition-delay: 0.4s;">
                        <img src="https://placehold.co/400x400/262626/f7f7f7?text=Retail+Bags" class="w-full h-full aspect-square object-cover transition duration-500 group-hover:scale-105" alt="Bags of retail coffee beans">
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. Contact / Location Section (Keep current layout) -->
        <section id="contact" class="section-padding bg-white">
            <div class="container mx-auto px-4 lg:flex gap-16 items-center">
                 <!-- Contact Info (Left side on desktop) -->
                <div class="lg:w-1/2 mb-10 lg:mb-0 animate-on-scroll">
                    <p class="text-sm uppercase tracking-widest font-semibold mb-3" style="color: var(--color-secondary);">Need a Space?</p>
                     <!-- H2 now uses hollow text -->
                    <h2 class="font-playfair text-5xl sm:text-6xl lg:text-7xl font-bold mb-8 text-hollow" style="color: var(--color-primary);">
                        Our Location & Details
                    </h2>
                    
                    <div class="space-y-6 text-lg text-gray-700">
                        <div>
                            <h4 class="font-semibold text-neutral-800 mb-1">Address</h4>
                            <p>456 Main Street, Artisan Quarter, NY 10001</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-neutral-800 mb-1">Hours</h4>
                            <p>Mon - Sat: 7:00am - 7:00pm</p>
                            <p>Sunday: 9:00am - 5:00pm</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-neutral-800 mb-1">Contact</h4>
                            <p>Email: <a href="mailto:contact@coffelo.com" class="text-neutral-800 hover:text-gray-500 transition">contact@coffelo.com</a></p>
                            <p>Phone: <a href="tel:+15559876543" class="text-neutral-800 hover:text-gray-500 transition">+1 (555) 987-6543</a></p>
                        </div>
                    </div>
                    
                    <button class="mt-10 inline-block bg-white border-2 border-neutral-800 hover:bg-neutral-800 hover:text-white text-neutral-800 py-3 px-8 rounded-full font-semibold transition duration-300 shadow-lg transform hover:scale-[1.05]">
                        Get Directions
                    </button>
                </div>
                
                <!-- Map Placeholder (Right side on desktop) -->
                <div class="lg:w-1/2 animate-on-scroll delay-200">
                    <div class="w-full h-96 bg-gray-200 rounded-lg shadow-xl overflow-hidden flex items-center justify-center border-4 border-white">
                        <p class="text-gray-500 font-medium">Map Placeholder (Google Maps Embed)</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 11. Footer -->
    <footer class="bg-neutral-800 text-gray-300 pt-20 pb-10">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10 border-b border-neutral-700 pb-10 mb-8">
                
                <!-- Column 1: Logo & Mission -->
                <div class="animate-on-scroll" style="transition-delay: 0.1s;">
                    <!-- Logo now uppercase via CSS -->
                    <a href="#" class="text-3xl font-playfair font-bold text-white mb-4 block uppercase">Coffelo</a>
                    <p class="text-sm">Modern coffee culture, refined taste. Dedicated to high quality and thoughtful design.</p>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="animate-on-scroll" style="transition-delay: 0.2s;">
                    <h4 class="text-lg font-semibold mb-4 text-white">Explore</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#story" class="hover:text-gray-500 transition">Our Philosophy</a></li>
                        <li><a href="#menu" class="hover:text-gray-500 transition">Food & Drink</a></li>
                        <li><a href="#" class="hover:text-gray-500 transition">Online Store</a></li>
                        <li><a href="#" class="hover:text-gray-500 transition">Gift Cards</a></li>
                    </ul>
                </div>

                <!-- Column 3: Legal & Help -->
                <div class="animate-on-scroll" style="transition-delay: 0.3s;">
                    <h4 class="text-lg font-semibold mb-4 text-white">Info</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-gray-500 transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-gray-500 transition">Terms of Use</a></li>
                        <li><a href="#" class="hover:text-gray-500 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-gray-500 transition">Careers</a></li>
                    </ul>
                </div>

                <!-- Column 4: Follow Us -->
                <div class="animate-on-scroll" style="transition-delay: 0.4s;">
                    <h4 class="text-lg font-semibold mb-4 text-white">Connect</h4>
                    <p class="text-sm">Follow our journey on social media for daily updates and special offers.</p>
                    <div class="flex space-x-4 mt-4 text-xl">
                        <a href="#" class="hover:text-gray-500 transition" aria-label="Instagram">IG</a>
                        <a href="#" class="hover:text-gray-500 transition" aria-label="Facebook">FB</a>
                        <a href="#" class="hover:text-gray-500 transition" aria-label="Twitter">TW</a>
                    </div>
                </div>

            </div>

            <!-- Copyright -->
            <div class="text-center text-sm text-gray-500 pt-6">
                &copy; 2025 Coffelo. All Rights Reserved. Designed by Gemini.
            </div>
        </div>
    </footer>

    <script>
        // -------------------------------------
        // JAVASCRIPT FOR INTERACTIVITY & ANIMATION
        // -------------------------------------

        document.addEventListener('DOMContentLoaded', () => {
            
            // 1. Mobile Menu Toggle Logic
            const toggleButton = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mainHeader = document.getElementById('main-header');

            toggleButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                // Toggle accessibility attributes
                const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true' || false;
                toggleButton.setAttribute('aria-expanded', !isExpanded);
            });

            // Close mobile menu when a link is clicked
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    toggleButton.setAttribute('aria-expanded', 'false');
                });
            });

            // 2. Header Style Change on Scroll
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    mainHeader.classList.add('scrolled');
                } else {
                    mainHeader.classList.remove('scrolled');
                }
            });


            // 3. Intersection Observer for On-Scroll Animations
            const animateElements = document.querySelectorAll('.animate-on-scroll');
            
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                // Trigger when 10% of the element is visible
                threshold: 0.1 
            };

            const observerCallback = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Element is in view, make it visible
                        entry.target.classList.add('is-visible');
                        // Stop observing once visible
                        observer.unobserve(entry.target);
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);

            animateElements.forEach(element => {
                observer.observe(element);
            });


            // 4. Text Carousel Logic
            const carousel = document.getElementById('carousel-content');
            const slides = carousel ? carousel.querySelectorAll('.carousel-slide') : [];
            const dotsContainer = document.getElementById('carousel-dots');
            let currentSlide = 0;
            let slideInterval; // Use a variable for the interval

            // Function to update which dot is active
            function updateDots() {
                if (!dotsContainer) return;
                dotsContainer.innerHTML = ''; // Clear existing dots
                slides.forEach((_, index) => {
                    const dot = document.createElement('button');
                    dot.classList.add('w-3', 'h-3', 'rounded-full', 'transition', 'duration-300');
                    dot.setAttribute('aria-label', `Go to slide ${index + 1}`);
                    dot.dataset.slideIndex = index;

                    if (index === currentSlide) {
                        // Use the primary dark color for the active dot
                        dot.classList.add('bg-neutral-800'); 
                    } else {
                        dot.classList.add('bg-gray-300', 'hover:bg-gray-500'); // Inactive dot color
                    }

                    dot.addEventListener('click', () => {
                        resetInterval();
                        showSlide(index);
                    });
                    dotsContainer.appendChild(dot);
                });
            }

            function showSlide(index) {
                if (!carousel || slides.length === 0) return;

                currentSlide = index; // Update current slide index

                // Hide all and prepare for transition
                slides.forEach(slide => {
                    // Start fade out transition
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'transition', 'duration-500');
                    
                    // Hide after transition duration
                    setTimeout(() => {
                        if (slide !== slides[currentSlide]) {
                            slide.classList.add('hidden');
                        }
                    }, 500);
                });

                // Show the current slide with transition
                const targetSlide = slides[currentSlide];
                if (targetSlide) {
                    targetSlide.classList.remove('hidden');
                    // Use setTimeout to ensure transition happens after display change
                    setTimeout(() => {
                        targetSlide.classList.add('opacity-100');
                        targetSlide.classList.remove('opacity-0');
                    }, 50); // Small delay to trigger CSS transition
                }
                updateDots(); // Update dots after showing slide
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function resetInterval() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }

            if (slides.length > 0) {
                showSlide(currentSlide);
                resetInterval(); // Start the interval
            }

        });
    </script>
</body>
</html>
