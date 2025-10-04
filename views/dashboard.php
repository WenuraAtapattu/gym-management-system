<?php require 'common/header.php'; ?>

<!-- Hero Section -->
<div class="relative w-full h-[80vh] bg-[url('image/page-banner.jpg')] bg-cover bg-center">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="relative h-full flex flex-col justify-center items-start px-8 md:px-20 gap-6">
        <h1 class="text-7xl font-bold text-white leading-tight">
            <span class="text-orange-500">DISCOVER</span><br>
            Premium Fitness Equipment
        </h1>
        <p class="text-xl text-white max-w-xl">Transform your fitness journey with our high-quality, durable equipment designed for professionals and enthusiasts alike.</p>
        <div class="flex gap-4">
            <a href="/products" class="bg-orange-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition duration-300">Shop Now</a>
            <a href="#featured" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-orange-500 transition duration-300">Featured Products</a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="bg-gray-50 py-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-12">
            <div class="text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-6">🏋️‍♂️</div>
                <h3 class="text-2xl font-bold mb-4">Heavy Duty Frames</h3>
                <p class="text-gray-600">Engineered from industrial-grade steel. No flex, no compromise. Built to last.</p>
            </div>
            <div class="text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-6">🔧</div>
                <h3 class="text-2xl font-bold mb-4">Modular Systems</h3>
                <p class="text-gray-600">Customize your rack, cable, or bench setup to fit your space and goals perfectly.</p>
            </div>
            <div class="text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-6">🇱🇰</div>
                <h3 class="text-2xl font-bold mb-4">Made in Sri Lanka</h3>
                <p class="text-gray-600">Local craftsmanship, global strength standards. Proudly built at home.</p>
            </div>
        </div>
    </div>
</div>

<!-- Full-width Banner Section -->
<div class="w-full h-[400px] md:h-[500px] relative bg-[url('image/page-banner4.jpg')] bg-cover bg-center flex items-end rounded-2xl overflow-hidden mb-12">
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
    <div class="relative z-10 p-8 md:p-16 text-white w-full">
        <h3 class="text-3xl md:text-4xl font-bold mb-2">Premium Equipment</h3>
        <p class="mb-4 text-lg md:text-xl max-w-xl">Discover our collection of high-end fitness equipment</p>
        <a href="/products" class="inline-block bg-orange-500 text-white px-8 py-3 rounded-lg hover:bg-orange-600 transition duration-300 font-semibold">Explore</a>
    </div>
</div>

<!-- What Are You Looking For Section (Product Cards) -->
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold text-center mb-8">WHAT ARE YOU LOOKING FOR</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($items as $item) { ?>
            <div class="group relative flex flex-col bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden">
                <!-- Wishlist Icon -->
                <button class="absolute top-3 right-3 z-10 bg-white/80 p-1.5 rounded-full shadow hover:bg-orange-100 transition text-gray-400 hover:text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </button>
                <!-- Product Image -->
                <div class="relative w-full aspect-[1/1] bg-gray-100 flex items-center justify-center overflow-hidden">
                    <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105" />
                    <!-- Quick View Overlay -->
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="text-white text-base font-semibold bg-black/60 px-4 py-1.5 rounded-full">Quick View</span>
                    </div>
                </div>
                <!-- Card Content -->
                <div class="flex flex-col flex-1 px-4 pt-3 pb-4">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-semibold text-base text-gray-900 truncate" title="<?= $item['name'] ?>"><?= $item['name'] ?></h3>
                        <span class="bg-orange-100 text-orange-500 px-2 py-0.5 rounded-full text-xs font-medium ml-2">New</span>
                    </div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-orange-500 font-bold text-lg"><?= $item['price'] ?> LKR</span>
                        <span class="text-gray-400 line-through text-xs ml-2"><?= $item['price'] * 1.2 ?></span>
                    </div>
                    <div class="flex items-center gap-1 mb-3">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="text-xs text-gray-600">4.8</span>
                    </div>
                    <button onclick='addToCart(<?= json_encode([
                        "id" => $item["id"],
                        "name" => $item["name"],
                        "price" => $item["price"]
                    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                        class="mt-auto w-full bg-orange-500 text-white py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition duration-300 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                        </svg>
                        Add to Cart
                    </button>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- Featured Products Section -->
<div id="featured" class="container mx-auto px-4 py-16">
    <h2 class="text-2xl font-bold text-center mb-8">FEATURED PRODUCTS</h2>
    
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach ($featured as $item): ?>
            <div class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <div class="relative aspect-[4/3] overflow-hidden">
                    <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover bg-center transition-transform duration-300 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    <div class="absolute top-2 right-2 flex flex-col gap-1">
                        <button class="bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-sm hover:bg-orange-500 hover:text-white transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button class="bg-white/90 backdrop-blur-sm p-1.5 rounded-full shadow-sm hover:bg-orange-500 hover:text-white transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-3">
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="font-medium text-sm text-gray-800 group-hover:text-orange-500 transition duration-300 truncate"><?= $item['name'] ?></h3>
                        <span class="bg-orange-100 text-orange-500 px-1.5 py-0.5 rounded-full text-xs font-medium">Featured</span>
                    </div>
                    <div class="flex items-center gap-1 mb-1">
                        <div class="flex items-center">
                            <?php for($i = 0; $i < 5; $i++): ?>
                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            <?php endfor; ?>
                        </div>
                        <span class="text-xs text-gray-600">(24)</span>
                    </div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-1">
                            <span class="text-orange-500 font-semibold text-sm"><?= $item['price'] ?> LKR</span>
                            <span class="text-gray-400 line-through text-xs"><?= $item['price'] * 1.2 ?></span>
                        </div>
                        <span class="text-green-500 text-xs font-medium">In Stock</span>
                    </div>
                    <button onclick='addToCart(<?= json_encode([
                        "id" => $item["id"],
                        "name" => $item["name"],
                        "price" => $item["price"]
                    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' 
                        class="w-full bg-orange-500 text-white py-1.5 rounded-md text-sm font-medium hover:bg-orange-600 transition duration-300 flex items-center justify-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                        </svg>
                        Add to Cart
                    </button>
                </div>
            </div>
        <?php endforeach ?>
    </div>

    <div class="text-center mt-12">
        <a href="/products" class="inline-block bg-orange-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition duration-300">View All Products</a>
    </div>
</div>

<!-- Testimonials Section -->
<div class="bg-gray-50 py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Trusted by Pros & Powerhouses</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl text-orange-500 mb-4">"</div>
                <p class="text-gray-700 mb-6">Most reliable equipment I've ever used. Durable under daily abuse. Perfect for professional training.</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">CR</div>
                    <div class="ml-4">
                        <div class="font-semibold">Coach Ruwan</div>
                        <div class="text-gray-500">PowerHouse Gym</div>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl text-orange-500 mb-4">"</div>
                <p class="text-gray-700 mb-6">Custom-built my entire home gym with Steel Muscle. Worth every rupee. Quality that lasts.</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">SH</div>
                    <div class="ml-4">
                        <div class="font-semibold">Shanuka</div>
                        <div class="text-gray-500">Home Gym Owner</div>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl text-orange-500 mb-4">"</div>
                <p class="text-gray-700 mb-6">Clients love the look and feel of the equipment. It elevates the whole gym experience.</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">KS</div>
                    <div class="ml-4">
                        <div class="font-semibold">Kasun</div>
                        <div class="text-gray-500">Studio Owner</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'common/footer.php'; ?>