<?php require 'common/header.php' ?>

<!-- banner -->
<img class="h-auto w-[100vw]" src="image/page-banner3.jpg" alt="">

<div class="h-full w-[100vw] flex flex-col sm:flex-row justify-center p-10">
    <!-- Login form -->
    <div class="flex-col w-full">
        <div class="my-10 font-bold italic text-4xl">Login</div>
        <form method="POST" action="/login" class="bg-white/50 p-6 min-w-[300px] shadow-md w-[80vw] sm:w-[45vw] z-10 relative border-2 border">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col font-bold text-xl">
                    <label for="email">Username or email address:</label>
                    <input id="email" type="text" name="email" placeholder="Email" class="w-full bg-white mt-1 p-2 border border-blue-500 rounded hover:scale-105 hover:border-green-500 transition ease-in-out" required>
                </div>
                        
                <div class="flex flex-col font-bold text-xl">
                    <label for="password">Password:</label>
                    <input id="password" type="password" name="password" placeholder="Password" class="w-full bg-white mt-1 p-2 border border-blue-500 rounded hover:scale-105 hover:border-green-500 transition ease-in-out" required>
                </div>

                <div class="w-full flex justify-between items-baseline">
                    <?php if ( isset($_SESSION['login-failed-message']) ){ ?>
                        <p class="w-full text-red-500 text-center">
                            <?= $_SESSION['login-failed-message'] ?>
                        </p> 
                    <?php 
                        $_SESSION['login-failed-message'] = null;
                        } 
                    ?>
                </div>

                <div class="w-full flex justify-between">
                    <button class="w-full bg-orange-700 font-bold max-w-25 text-white p-2 rounded mt-2 hover:scale-105 hover:bg-orange-900 transition ease-in-out" type="submit">Login</button>
                    <div class="ps-5 flex justify-center gap-5">
                        <input type="checkbox" name="remember" id="">
                        <div class="flex items-center">
                            Remember me
                        </div>
                    </div>
                </div>
                <div class="flex justify-between">
                    <a href="#">Lost your password?</a>
                    <a class="text-orange-500" href="/admin-login">Administrator login</a>
                </div>
            </div>
        </form>
    </div>
    <!-- signup form -->
    <div class="flex-col">
        <div class="my-10 font-bold italic text-4xl">Register</div>
        <form method="POST" action="/register" class="bg-white/50 sm:ms-10 p-6 min-w-[300px] shadow-md w-[80vw] sm:w-[45vw] z-10 relative border-2 border">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col font-bold text-xl">
                    <label for="email">E - mail address:</label>
                    <input id="email" type="email" name="reg_email" placeholder="Email" class="w-full bg-white mt-1 p-2 border border-blue-500 rounded hover:scale-105 hover:border-green-500 transition ease-in-out" required>
                </div>
                            
                A password will be sent to your email address
                <div class="gap-5 flex">
                    <input type="checkbox" name="remember" id="">
                    <div class="flex items-center">
                        Subscribe to our news letter
                    </div>
                </div>
                <button class="w-full bg-orange-700 font-bold max-w-25 text-white p-2 rounded mt-2 hover:scale-105 hover:bg-orange-900 transition ease-in-out" type="submit">Register</button>
            </div>
        </form>
    </div>            
</div>

<?php require 'common/footer.php'; ?>