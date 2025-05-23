            <!-- end section -->
        <div class="w-[100vw] px-4 py-14 mt-auto theme-footer bg-neutral-400">
            <span class="font-bold text-2xl flex justify-center mb-10">Our Brands</span>
            <div class="container mx-auto grid grid-cols-2 lg:grid-cols-4 justify-items-center">
                <img class="h-15" src="/image/strechit_logo.png" alt="strchit">
                <img class="h-15" src="/image/gymin_logo.png" alt="gymin">
                <img class="h-15 lg:m-0 m-10" src="/image/mueller_logo.png" alt="mueller">
                <img class="h-15 lg:m-0 m-10" src="/image/tapeit_logo.png" alt="tapeit">
            </div>
        </div>

        <div class="w-[100vw] px-4 mt-auto theme-footer bg-neutral-700 text-white">
            
            <div class="flex justify-center py-10">
                <div class="mx-auto container flex justify-between">
                    <div>
                        <p class="font-bold">Contact details</p>
                        <p>+94 76 123 4567</p>
                        <p>gymmanagementsystem@example.com</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">Stores</p>
                        <p>Kandy</p>
                        <p>Colombo</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="message" class="opacity-0 scale-50 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20 bg-white border-1 w-200 h-105 flex flex-col justify-center items-center rounded-xl transition-opacity ease-in-out">
            <svg height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 506.4 506.4" xml:space="preserve" fill="#000000">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <circle style="fill:#54B265;" cx="253.2" cy="253.2" r="249.2"></circle>
                    <path style="fill:#F4EFEF;" d="M372.8,200.4l-11.2-11.2c-4.4-4.4-12-4.4-16.4,0L232,302.4l-69.6-69.6c-4.4-4.4-12-4.4-16.4,0 L134.4,244c-4.4,4.4-4.4,12,0,16.4l89.2,89.2c4.4,4.4,12,4.4,16.4,0l0,0l0,0l10.4-10.4l0.8-0.8l121.6-121.6 C377.2,212.4,377.2,205.2,372.8,200.4z"></path>
                    <path d="M253.2,506.4C113.6,506.4,0,392.8,0,253.2S113.6,0,253.2,0s253.2,113.6,253.2,253.2S392.8,506.4,253.2,506.4z M253.2,8 C118,8,8,118,8,253.2s110,245.2,245.2,245.2s245.2-110,245.2-245.2S388.4,8,253.2,8z"></path>
                    <path d="M231.6,357.2c-4,0-8-1.6-11.2-4.4l-89.2-89.2c-6-6-6-16,0-22l11.6-11.6c6-6,16.4-6,22,0l66.8,66.8L342,186.4 c2.8-2.8,6.8-4.4,11.2-4.4c4,0,8,1.6,11.2,4.4l11.2,11.2l0,0c6,6,6,16,0,22L242.8,352.4C239.6,355.6,235.6,357.2,231.6,357.2z M154,233.6c-2,0-4,0.8-5.6,2.4l-11.6,11.6c-2.8,2.8-2.8,8,0,10.8l89.2,89.2c2.8,2.8,8,2.8,10.8,0l132.8-132.8c2.8-2.8,2.8-8,0-10.8 l-11.2-11.2c-2.8-2.8-8-2.8-10.8,0L234.4,306c-1.6,1.6-4,1.6-5.6,0l-69.6-69.6C158,234.4,156,233.6,154,233.6z"></path>
                </g>
            </svg>

            <?php if( strlen($messageLoginText) > 0 ){ ?>
                
                <div class="text-green-500 font-bold text-6xl">Signed up successful!</div>
                <div class="p-2 text-xl"> You're pasword is as follows please make sure to not loose it !</div>
                <div id="message_detail" class="text-xl"><?php echo $messageLoginText ?? '' ?></div>
                
            <?php } else if( strlen($purchaseMessage) > 0 ){ ?>
                
                <div class="text-green-500 font-bold text-6xl">Success</div>
                <div id="message_detail" class="text-xl"><?php echo $purchaseMessage ?? '' ?></div>
                <div class="p-2 text-xl">You will be contacted when your order is ready.</div>
            
            <?php } ?>
            <div>
                <button 
                    onclick="closeError()"
                    class="bg-gray-400 h-10 w-50 mt-5 border border-black rounded-md hover:scale-105 hover:bg-gray-800 transition ease-in-out font-bold text-white">Okay</button>
                </div>
            </div>
        </div>

        <!-- purchase display -->
        <div id="purchase_view" class="hidden fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-60 w-[80vw] h-[80vh] bg-gray-200 rounded-md border flex flex-col">
            <!-- Header -->
            <div class="w-full text-2xl font-bold p-6">Proceed Order</div>

            <!-- Table content area -->
            <div class="flex-1 overflow-y-auto px-10">
                <table class="w-full border-collapse border border-gray-200 rounded bg-white">
                    <thead>
                        <tr>
                            <th class="font-bold p-5 border">Item</th>
                            <th class="font-bold p-5 border">Price</th>
                            <th class="font-bold p-5 border">Qty</th>
                            <th class="font-bold p-5 border">Amount</th>
                            <th class="font-bold p-5 border">Action</th>
                        </tr>
                    </thead>
                    <tbody id="proceed_table">
                        <!-- Rows added dynamically -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="bg-gray-200 border-none"></td>
                            <td class="bg-gray-200 border-none"></td>
                            <td id="total_qty_proceed" class="font-bold p-5 border"></td>
                            <td id="total_proceed" class="font-bold p-5 border"></td>
                            <td class="bg-gray-200 border-none"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Buttons -->
            <div class="w-full flex justify-between px-10 py-5">
                <button onclick="clearCart();" class="rounded-xl border-2 border-red-500 text-red-500 font-bold hover:border-gray-500 hover:text-gray-500 px-4 py-2">
                    Discard
                </button>
                <button onclick="makePurchaseOrder();" class="rounded-xl border-2 border-green-500 text-green-500 font-bold hover:border-gray-500 hover:text-gray-500 px-4 py-2">
                    Purchase
                </button>
            </div>

            <!-- close button -->
            <div onclick="close_purchase_view()" class="absolute z-50 right-0 top-0 pt-2 pe-2 h-8 w-8 hover:scale-105">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5" d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z" fill="rgb(199, 0, 0)"></path>
                        <path d="M8.96967 8.96967C9.26256 8.67678 9.73744 8.67678 10.0303 8.96967L12 10.9394L13.9697 8.96969C14.2626 8.6768 14.7374 8.6768 15.0303 8.96969C15.3232 9.26258 15.3232 9.73746 15.0303 10.0303L13.0607 12L15.0303 13.9697C15.3232 14.2625 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2625 15.3232 13.9696 15.0303L12 13.0607L10.0304 15.0303C9.73746 15.3232 9.26258 15.3232 8.96969 15.0303C8.6768 14.7374 8.6768 14.2626 8.96969 13.9697L10.9394 12L8.96967 10.0303C8.67678 9.73744 8.67678 9.26256 8.96967 8.96967Z" fill="#ffffff"></path> 
                    </g>
                </svg>
            </div>
        </div>

        <!-- <script src="./functions/app.js"></script> -->
    </body>
</html>

<script>
    <?php if ($hasLoginMessage): ?>
        document.addEventListener("DOMContentLoaded", function () {
            const msg = document.getElementById("message");
            if (msg) {
                message.classList.remove('opacity-0', 'scale-50');
                message.classList.add('opacity-100', 'scale-100');
            }
        });
    <?php 
        $hasLoginMessage = false;
        $messageLoginText = null;
        endif; 
    ?>

    <?php if($hasPurchaseMessage): ?>
        document.addEventListener("DOMContentLoaded", function () {
            cartItems = [];
            localStorage.cartItems = "[]";
            const msg = document.getElementById("message");
            if (msg) {
                message.classList.remove('opacity-0', 'scale-50');
                message.classList.add('opacity-100', 'scale-100');
            }
        });
    <?php 
        $hasPurchaseMessage = false;
        $purchaseMessage = null;
        endif; 
    ?>
</script>