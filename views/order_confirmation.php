<?php require 'common/header.php'; ?>

<!-- content -->
<div class="container w-[100vw]">

    <div class="w-[100vw] flex justify-center my-10">
        <div class="w-9/10 bg-gray-200 border shadow-xl rounded-md p-10">
            <div class="w-full text-2xl font-bold">Confirm Order</div>
            <table class="w-full border-collapse border border-gray-200 rounded bg-white">
                <thead>
                    <tr>
                        <th class="font-bold p-5 border">Item</th>
                        <th class="font-bold p-5 border">Price</th>
                        <th class="font-bold p-5 border">Qty</th>
                        <th class="font-bold p-5 border">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order_products as $products):?>
                        <tr>
                            <td class="border p-3"><?= $products['product_name']?></td>
                            <td class="border p-3 text-right"><?= $products['item_price']?></td>
                            <td class="border p-3 text-right"><?= $products['quantity']?></td>
                            <td class="border p-3 text-right"><?= $products['total']?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="bg-gray-200 border-none"></td>
                        <td class="bg-gray-200 border-none"></td>
                        <td class="font-bold p-2 border text-right">
                            <?php
                            $quantity_sum = 0;
                            foreach ($order_products as $item) {
                                $quantity_sum += $item['quantity'];
                            }
                            echo $quantity_sum;
                            ?>
                        </td>                      
                        <td class="font-bold p-2 border text-right"><?=$order_products[0]['total_amount']?></td>
                        <td class="bg-gray-200 border-none"></td>
                    </tr>
                </tfoot>
            </table>
            <form action="/order/confirm" method="POST" class="w-full bg-gray-200 pt-10">
                <p class="flex justify-center p-3 m-2 mt-2 border-y-2 font-bold">Payment Details</p>
                <div class="grid grid-cols-2 justify-items-center">
                    <div class="flex flex-col w-3/4">
                        <label for="payment-method">Payment Method : </label>
                        <select class="border rounded bg-white p-1 w-full" name="payment-method" id="payment-method">
                            <option value="cash">Cash</option>
                            <option value="cash">VISA</option>
                        <select>
                    </div>
                    <div class="flex flex-col w-3/4">
                        <label for="payment-amount">Amount : </label>
                        <input required class="border rounded bg-white p-1" type="number" name="payment-amount" id="payment-amount" value="<?= $order_products[0]['total_amount'] ?? '' ?>">
                    </div>
                </div>
                <p class="flex justify-center p-3 m-2 mt-2 border-y-2 font-bold">Customer Details</p>
                <div class="grid grid-cols-2 justify-items-center">
                    <input hidden type="number" name="id" id="id" value="<?=$id?>">
                    <div class="flex flex-col w-3/4">
                        <label for="user-city">City : </label>
                        <input required class="border rounded bg-white p-1" type="text" name="user-city" id="user-city" value="<?= $_SESSION['user']['city'] ?>">
                    </div>
                    <div class="flex flex-col w-3/4">
                        <label for="user-street">Street : </label>
                        <input required class="border rounded bg-white p-1" type="text" name="user-street" id="user-street" value="<?= $_SESSION['user']['street'] ?>">
                    </div>
                    <div class="flex flex-col w-3/4">
                        <label for="user-state">State : </label>
                        <input required class="border rounded bg-white p-1" type="text" name="user-state" id="user-state" value="<?= $_SESSION['user']['state'] ?>">
                    </div>
                    <div class="flex flex-col w-3/4">
                        <label for="user-postal">Postal Code : </label>
                        <input required class="border rounded bg-white p-1" type="text" name="user-postal" id="user-postal">
                    </div>
                    <div class="flex flex-col w-3/4">
                        <label for="mobile-number">Mobile Number : </label>
                        <input required class="border rounded bg-white p-1" type="text" name="mobile-number" id="mobile-number" value="<?= $_SESSION['user']['phone'] ?>">
                    </div>
                </div>
                <div class="flex justify-end mt-5">
                    <input class="font-bold border-3 rounded-lg text-green-600 border-green-600 p-2 hover:text-gray-800 hover:border-gray-800" type="submit" value="Place Order">
                </div>
            </form>
        </div>
    </div>
    <?php require 'common/footer.php'; ?>
