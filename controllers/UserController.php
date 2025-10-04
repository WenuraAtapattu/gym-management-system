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
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $type = $_POST['type'] ?? 'customer';
        $phone = $_POST['phone'] ?? null;
        $street = $_POST['street'] ?? null;
        $city = $_POST['city'] ?? null;
        $state = $_POST['state'] ?? null;

        User::create(
            $name,
            $email,
            $password,
            $type,
            $phone,
            $street,
            $city,
            $state
        );
        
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
