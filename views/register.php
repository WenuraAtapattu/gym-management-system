<?php require 'common/header.php'; ?>
<div class="flex justify-center items-center min-h-screen bg-neutral-100">
    <form action="/auth/register" method="POST" class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Create an Account</h2>
        <?php if (!empty(
            $_SESSION['register_error'])): ?>
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-center">
                <?= htmlspecialchars($_SESSION['register_error']) ?>
            </div>
        <?php unset($_SESSION['register_error']); endif; ?>
        <div class="mb-4">
            <label class="block mb-1 font-semibold" for="name">Name</label>
            <input type="text" id="name" name="name" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold" for="email">Email</label>
            <input type="email" id="email" name="email" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold" for="password">Password</label>
            <input type="password" id="password" name="password" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-6">
            <label class="block mb-1 font-semibold" for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required class="w-full border rounded px-3 py-2" />
        </div>
        <button type="submit" class="w-full bg-orange-500 text-orange-50 py-2 rounded-lg font-semibold border-2 border-orange-500 transition">Register</button>
        <div class="mt-4 text-center text-sm">
            Already have an account? <a href="/login" class="text-orange-500 hover:underline">Login</a>
        </div>
    </form>
</div>
<?php require 'common/footer.php'; ?> 