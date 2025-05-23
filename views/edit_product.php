<?php require 'common/header.php'; ?>

        <!-- content -->
        <div class="bg-gray-100 p-20 flex justify-center">
            <div class="border border-gray-300 border-md rounded shadow-xl max-w-[800px] min-w-[450px] h-[470px] bg-white font-bold">
                <h1 class="text-2xl p-4">Edit item</h1>
                <!-- items add form -->
                <form action="/product/update" method="POST" enctype="multipart/form-data" class="p-4">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <label for="name">Product Name:</label>
                    <input name="name" class="border rounded p-2 w-full mb-4" placeholder="Product Name" required value="<?= $item['name'] ?>">
                    
                    <label for="brand">Product Brand:</label>
                    <input name="brand" class="border rounded p-2 w-full mb-4" placeholder="Product Description" required value="<?= $item['brand'] ?>">
                    
                    <label for="price">Product Price:</label>
                    <input name="price" class="border rounded p-2 w-full mb-4" placeholder="Product Price" required value="<?= $item['price'] ?>">
                    
                    <label for="image">Add image</label>
                    <input name="image" type="file" class="border rounded p-2 w-full mb-4" placeholder="Add New Image">
                    
                    <div class="w-full h-full flex justify-end items-end">
                        <button type="submit" class="bg-blue-500 text-white p-2 rounded w-20">Save</button>
                    </div>
                </form>
            </div>
        </div>
         
<?php require 'common/footer.php'; ?>