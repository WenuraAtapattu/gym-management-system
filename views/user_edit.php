
<?php require_once 'common/header.php';?>

<!-- content -->
<div class="bg-gray-100 p-20 flex justify-center">
    <div class="border border-gray-300 border-md rounded shadow-xl max-w-[800px] min-w-[450px] bg-white font-bold">
        <h1 class="text-2xl p-4">Edit User</h1>
        <!-- items add form -->
        <form action="/user/update" method="POST" enctype="multipart/form-data" class="p-4">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
            <label for="name">Name:</label>
            <input name="Name" readonly class="border rounded p-2 w-full mb-4" placeholder="Name" required value="<?= $item['username'] ?>">
            
            <label for="brand">Email:</label>
            <input name="Email" class="border rounded p-2 w-full mb-4" placeholder="Email" required value="<?= $item['email'] ?>">
            
            <label for="price">Type:</label>
            <select name="Type" class="border rounded p-2 w-full mb-4" placeholder="Type" required>
                <?php foreach ([
                    ['id' => 1, 'name' => 'Admin'],
                    ['id' => 0, 'name' => 'Customer'],
                    ] as $type){ ?>
                    <option 
                        value="<?= $type['id'] ?>" 
                        <?= $item['type'] == $item['user_type'] ? "selected" : "" ?>
                        >
                            <?= $type['name'] ?>
                    </option>
                <?php } ?>
            </select>
            
            <label for="price">Phone:</label>
            <input name="Phone" class="border rounded p-2 w-full mb-4" placeholder="Phone" required value="<?= $item['phone'] ?>">
            
            <label for="price">Street:</label>
            <input name="Street" class="border rounded p-2 w-full mb-4" placeholder="Street" required value="<?= $item['street'] ?>">
            
            <label for="price">City:</label>
            <input name="City" class="border rounded p-2 w-full mb-4" placeholder="City" required value="<?= $item['city'] ?>">
            
            <label for="price">State:</label>
            <input name="State" class="border rounded p-2 w-full mb-4" placeholder="State" required value="<?= $item['state'] ?>">
            
            <hr class="my-4">
            <h2 class="mb-4 text-lg">Update password</h2>

            <label for="passw">New password:</label>
            <input type="password" onkeyup="password_validations(event)" name="passw" class="border rounded p-2 w-full mb-4" placeholder="No changes">
            
            <label for="passw_conf">Confirm password:</label>
            <input type="password" onkeyup="password_validations(event)" name="passw_conf" class="border rounded p-2 w-full mb-4" placeholder="No changes" >
            
            <p id="password_match_status" class="w-full text-center"></p>

            <div class="w-full h-full flex justify-end items-end">
                <button id="save_btn" type="submit" class="bg-blue-500 hover:cursor-pointer text-white p-2 rounded w-20 disabled:bg-neutral-500 disabled:cursor-not-allowed transition">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function password_validations(event){
        const passw = document.querySelector('input[name="passw"]');
        const passw_conf = document.querySelector('input[name="passw_conf"]');
        const password_match_status = document.querySelector('p#password_match_status');
        const save_btn = document.querySelector('button#save_btn');
        
        if(passw.value.length == 0 && passw_conf.value.length == 0){
            password_match_status.innerHTML = '';
            save_btn.disabled = false;

            return
        }

        if(passw.value != passw_conf.value){
            password_match_status.classList.remove('text-green-500');
            password_match_status.classList.add('text-red-500');
            save_btn.disabled = true;
            password_match_status.innerHTML = 'Passwords do not match. Please recheck';
        }
        else {
            password_match_status.classList.remove('text-red-500');
            password_match_status.classList.add('text-green-500');
            save_btn.disabled = false;
            password_match_status.innerHTML = 'Passwords match!';
        }

    }
</script>

<?php require 'common/footer.php'; ?>