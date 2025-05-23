<?php require 'common/header.php'; ?>

<div class="w-[100vw] h-100 bg-[url('image/page-banner.jpg')] bg-gray-300 bg-cover bg-center flex flex-col justify-center ps-30 gap-5">
    <div class="text-orange-600 text-6xl font-bold italic">DISCOVER</div>
    <div class="text-white text-xl">Hight quality products</div>
    <a href="/products" class="bg-transparent border-3 py-2 px-5 rounded-xl w-30 text-orange-600 border-orange-600 font-bold hover:border-gray-500 hover:text-gray-500 flex justify-center">SHOP</a>
</div>

<!-- content -->
<div class="container w-[100vw]">

    <div class="flex w-[100vw] justify-center p-10 font-bold text-xl">WHAT ARE YOU LOOKING FOR</div>

    <div class="grid grid-cols-1 lg:grid-cols-2 w-[100vw] gap-x-4">

        <div class="row-start-2 lg:row-start-1 bg-[url('image/page-banner4.jpg')] bg-center bg-cover min-h-[200px]">
            <!-- <img src="image/page-banner4.jpg" class="rounded h-[800px] object-cover lg:block"> -->
        </div>

        <div class="flex flex-wrap justify-items-center gap-4 justify-evenly my-4">
            <?php // $items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0];$items[] = $items[0]; 
            ?>
            <?php foreach ($items as $item) { ?>

                <div class="col-auto"
                    onclick='addToCart(<?= json_encode([
                                            "id" => $item["id"],
                                            "name" => $item["name"],
                                            "price" => $item["price"]
                                        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <div class="group relative border w-70 h-100 bg-[url('<?= $item['image'] ?>')] bg-center bg-cover flex justify-end items-end hover:brightness-50">
                        <button class="opacity-0 group-hover:opacity-100 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-md text-orange-500 border-5 p-3 border-orange-500 font-bold">Add To Cart</button>
                        <span class="m-4 text-md font-bold text-orange-600"><?= $item['price'] ?>LKR</span>
                    </div>
                    <div>
                        <?= $item['name'] ?>
                    </div>
                    <div class=""></div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Features -->
    <div class="w-[100vw] bg-gray-50 py-16">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8 px-6 text-center">
            <div>
                <div class="text-4xl mb-4">🏋️‍♂️</div>
                <h3 class="text-xl font-bold mb-2">Heavy Duty Frames</h3>
                <p class="text-gray-600">Engineered from industrial-grade steel. No flex, no compromise.</p>
            </div>
            <div>
                <div class="text-4xl mb-4">🔧</div>
                <h3 class="text-xl font-bold mb-2">Modular Systems</h3>
                <p class="text-gray-600">Customize your rack, cable, or bench setup to fit your space and goals.</p>
            </div>
            <div>
                <div class="text-4xl mb-4">🇱🇰</div>
                <h3 class="text-xl font-bold mb-2">Made in Sri Lanka</h3>
                <p class="text-gray-600">Local craftsmanship, global strength standards. Proudly built at home.</p>
            </div>
        </div>
    </div>

    <div class="w-[100vw] my-8 flex justify-center text-2xl font-bold">FEATURED PRODUCTS</div>

    <div class="w-[100vw] px-5">
        <div class="flex justify-center overflow-y-scroll h-140 w-full  px-10">
            <?php foreach ($featured as $item): ?>
                <div class="w-100 h-140 mx-10">
                    <div class="border w-100 h-125 bg-[url('<?= $item['image'] ?>')] bg-cover bg-center"></div>
                    <div class="w-100 h-15 border flex justify-end p-2">
                        <button onclick='addToCart(<?= json_encode([
                                                        "id" => $item["id"],
                                                        "name" => $item["name"],
                                                        "price" => $item["price"]
                                                    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="text-orange-600 border-3 border-orange-500 p-4 rounded-xl flex justify-center items-center hover:border-black hover:text-black">ADD TO CART</button>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <div class="w-[100vw] mt-15 flex justify-center">
        <a href="/products" class="text-orange-600 border-3 border-orange-500 p-4 rounded-xl flex justify-center items-center hover:border-black hover:text-black">MORE PRODUCTS</a>
    </div>

    <!-- Testimonials -->
    <div class="w-[100vw] bg-white py-20">
        <div class="max-w-6xl mx-auto text-center px-6">
            <h2 class="text-3xl font-bold mb-8">Trusted by Pros & Powerhouses</h2>
            <div class="grid md:grid-cols-3 gap-8 text-left">
                <div class="p-6 bg-gray-50 rounded shadow">
                    <p class="mb-4 text-gray-700">"Most reliable equipment I’ve ever used. Durable under daily abuse."</p>
                    <div class="font-semibold">– Coach Ruwan, PowerHouse Gym</div>
                </div>
                <div class="p-6 bg-gray-50 rounded shadow">
                    <p class="mb-4 text-gray-700">"Custom-built my entire home gym with Steel Muscle. Worth every rupee."</p>
                    <div class="font-semibold">– Shanuka, Home Gym Owner</div>
                </div>
                <div class="p-6 bg-gray-50 rounded shadow">
                    <p class="mb-4 text-gray-700">"Clients love the look and feel of the equipment. It elevates the whole gym."</p>
                    <div class="font-semibold">– Kasun, Studio Owner</div>
                </div>
            </div>
        </div>
    </div>

    <?php require 'common/footer.php'; ?>