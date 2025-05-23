<?php
require_once '../models/User.php';

class UserController {
    public static function listItems() {
        $items = User::all();
        require_once '../views/user_index.php';
    }
    
    public static function createItemForm() {
        require_once '../views/create_user.php';
    }
    
    public static function saveNewItem() {
        $name = $_POST['name'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];
    
        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = basename($_FILES['image']['name']);
            $targetDir = __DIR__ . "/../public/uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $targetFile = $targetDir . $imageName;
    
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = "/uploads/" . $imageName;
            }
        }
    
        User::create($name, $brand, $price, $imagePath);
        header('Location: /users');
    }
    
    
    public static function editItemForm() {
        $id = $_GET['id'];
        $item = User::find($id);
        require_once '../views/user_edit.php';
    }
    
    public static function updateItem() {
        $id = $_POST['id'];
        $Name = $_POST['Name'];
        $Email = $_POST['Email'];
        $Type = $_POST['Type'];
        $Phone = $_POST['Phone'];
        $Street = $_POST['Street'];
        $City = $_POST['City'];
        $State = $_POST['State'];

        $hashedPassword = null;
        if( isset($_POST['passw']) && strlen($_POST['passw']) > 0 ){
            $hashedPassword = password_hash($_POST['passw'], PASSWORD_DEFAULT);
        }

        User::update(
            $id,
            $Name,
            $Email,
            $Type,
            $Phone,
            $Street,
            $City,
            $State,
            $hashedPassword
        );

        header('Location: /users');
    }
    
    public static function deleteItem() {
        $id = $_POST['id'];
        User::delete($id);
        header('Location: /users');
    }
}
