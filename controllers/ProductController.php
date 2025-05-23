<?php
require_once '../models/Product.php';

class ProductController {
    public static function listItems() {
        $items = Product::all();
        require_once '../views/products.php';
    }
    
    public static function createItemForm() {
        require_once '../views/create_product.php';
    }
    
    public static function saveNewItem() {
        $name = $_POST['name'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];
    
        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            
            // $imageName = basename($_FILES['image']['name']); unpredictable

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time() .'.'. $extension;

            $targetDir = __DIR__ . "/../public/uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $targetFile = $targetDir . $imageName;
    
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = "/uploads/" . $imageName;
            }
        }
    
        Product::create($name, $brand, $price, $imagePath);
        header('Location: /products');
    }
    
    
    public static function editItemForm() {
        $id = $_GET['id'];
        $item = Product::find($id);
        require_once '../views/edit_product.php';
    }
    
    public static function updateItem() {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];

        // Handle image upload
        $imagePath = Product::find($_POST['id'])['image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            
            // $imageName = basename($_FILES['image']['name']); // unpredictable
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time() .'.'. $extension;

            $targetDir = __DIR__ . "/../public/uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $targetFile = $targetDir . $imageName;
    
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = "/uploads/" . $imageName;
            }
        }

        Product::update($id, $name, $brand, $price, $imagePath);

        header('Location: /products');
    }
    
    public static function deleteItem() {
        $id = $_POST['id'];
        Product::delete($id);
        header('Location: /products');
    }
}
