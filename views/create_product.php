
<?php require 'common/header.php'; ?>

        <!-- content -->
        <div class="h-[calc(100vh-80px)] bg-gray-100 p-20 flex justify-center">
            <div class="border border-gray-300 border-md rounded shadow-xl max-w-[800px] min-w-[450px] h-[470px] bg-white font-bold">
                <h1 class="text-2xl p-4">Add New Item</h1>
                <!-- items add form -->
                <form action="/product/store" method="POST" enctype="multipart/form-data" class="p-4">
                    <label for="name">Product Name:</label>
                    <input name="name" class="border rounded p-2 w-full mb-4" placeholder="Product Name" required>
                    
                    <label for="brand">Product Brand:</label>
                    <input name="brand" class="border rounded p-2 w-full mb-4" placeholder="Product Description" required>
                    
                    <label for="price">Product Price:</label>
                    <input name="price" class="border rounded p-2 w-full mb-4" placeholder="Product Price" required>
                    
                    <label for="image">Add image</label>
                    <input name="image" type="file" class="border rounded p-2 w-full mb-4" placeholder="Add Image" required>
                    
                    <div class="w-full h-full flex justify-end items-end">
                        <button type="submit" class="bg-blue-500 text-white p-2 rounded w-20">Save</button>
                    </div>
                </form>
            </div>
        </div>

<?php require 'common/footer.php'; ?>