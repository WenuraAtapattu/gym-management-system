
<?php require_once 'common/header.php';?>

<!-- content -->
<div>
    <div class="w-[100vw] h-40 bg-gray-300 bg-cover bg-center flex justify-start items-end p-5 gap-5">
        <div class="flex items-center">
            <div class="text-orange-600 text-4xl font-bold italic">Users</div>
            <a href="/user-create" class="text-orange-600 font-bold p-3 rviews/users/index.phpounded border-2 border-orange-500 ms-10 hover:border-white hover:text-white <?= $_SESSION['user']['user_type'] == 1 ? 'block' : 'hidden' ?>">Add users</a>
        </div>
    </div>

    <div>
        <div class="flex justify-center gap-4 my-10 w-full">
            
            <div class="mx-auto overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-700 bg-white rounded-lg shadow-md">
                    <thead class="text-xs uppercase bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Phone</th>
                            <th class="px-6 py-3">Street</th>
                            <th class="px-6 py-3">City</th>
                            <th class="px-6 py-3">State</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">

                        <?php foreach($items as $item): ?>

                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4"><?= $item['username'] ?></td>
                                <td class="px-6 py-4"><?= $item['email'] ?></td>
                                <td class="px-6 py-4"><?= $item['user_type'] == 1 ? 'Admin' : 'Customer' ?></td>
                                <td class="px-6 py-4"><?= strlen($item['phone']) > 0 ? $item['phone'] : '-' ?></td>
                                <td class="px-6 py-4"><?= strlen($item['street']) > 0 ? $item['street'] : '-' ?></td>
                                <td class="px-6 py-4"><?= strlen($item['city']) > 0 ? $item['city'] : '-' ?></td>
                                <td class="px-6 py-4"><?= strlen($item['state']) > 0 ? $item['state'] : '-' ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        
                                        <div>
                                            <a href="user/edit?id=<?=$item['id']?>">
                                                <button class="px-2 py-1 text-xs text-white bg-blue-600 rounded hover:bg-blue-700">Edit</button>
                                            </a>
                                        </div>
                                        <div>
                                            <?php if($item['id'] != $_SESSION['user']['id'] ){ ?>
                                                <form action="/user/delete" method="post" onsubmit="deletion_form_submit(event)">
                                                    <input type="hidden" name="id" value="<?=$item["id"]?>">
                                                    <button class="px-2 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Delete</button>
                                                </form>
                                            <?php } else { ?>
                                                <button disabled class="px-2 py-1 text-xs text-white bg-neutral-600 rounded hover:bg-neutral-700">Delete</button>
                                            <?php }  ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach ?>

                    </tbody>
                </table>
            </div>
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