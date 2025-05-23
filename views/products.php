
<?php require 'common/header.php'; ?>

        <!-- content -->
        <div>
            <div class="w-[100vw] h-100 bg-[url('image/page-banner2.jpg')] bg-gray-300 bg-cover bg-center flex justify-start items-end p-10 gap-5">
                <div class="flex items-center">
                    <div class="text-orange-600 text-4xl font-bold italic">Shop</div>
                    <a href="/product-create" class="text-orange-600 font-bold p-3 rounded border-2 border-orange-500 ms-10 hover:border-white hover:text-white <?= $_SESSION['user']['user_type'] == 1 ? 'block' : 'hidden' ?>">Add Products</a>
                </div>
            </div>

            <div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 grid-row-5 justify-items-center gap-4 my-10">
                    <?php foreach($items as $item): ?>
                        <div class="mt-10">
                            <div onclick='addToCart(<?= json_encode([
                            "id" => $item["id"],
                            "name" => $item["name"],
                            "price" => $item["price"]
                        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'+ class="group relative border w-70 h-100 bg-[url('<?= $item['image'] ?>')] bg-center bg-cover flex justify-end items-end hover:brightness-50">
                                <button class="opacity-0 group-hover:opacity-100 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-md text-orange-500 border-5 p-3 border-orange-500 font-bold">Add To Cart</button>
                                <span class="m-4 text-md font-bold text-orange-600"><?= $item['price'] ?>LKR</span>
                            </div>
                            <div class="flex gap-x-3 mt-4 items-center">
                                <div class="grow">
                                    <?= $item['name']?>
                                </div>

                                <?php if($_SESSION['user']['user_type'] == 1) { ?>

                                    <div>
                                        <a href="product/edit?id=<?=$item['id']?>">
                                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 active:scale-95 transition duration-150">
                                                Edit
                                            </button>
                                        </a>
                                    </div>
                                    <div>
                                        <form action="/product/delete" method="post" onsubmit="deletion_form_submit(event)">
                                            <input type="hidden" name="id" value="<?=$item["id"]?>">
                                            <button  class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-800 active:scale-95 transition duration-150">
                                                Remove
                                            </button>
                                        </form>
                                    </div>

                                <?php } ?>
                                
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>

        
    <script>
        function deletion_form_submit(event){
            event.preventDefault();

            if( confirm("Confirm Delete?") ){
                document.getElementById(event.target.submit())
            }
        }
    </script>

<?php require 'common/footer.php'; ?>