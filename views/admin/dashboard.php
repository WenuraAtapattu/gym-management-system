<?php 
require_once '../views/common/header.php';

// Check if user is admin
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] != 1) {
    header('Location: /login');
    exit;
}
?>

<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-md">
        <div class="p-4 bg-orange-600">
            <h2 class="text-2xl font-semibold text-white">Admin Panel</h2>
        </div>
        <nav class="mt-4">
            <a href="/admin/dashboard" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600 <?= $_SERVER['REQUEST_URI'] === '/admin/dashboard' ? 'bg-orange-100 text-orange-600' : '' ?>">
                📊 Dashboard
            </a>
            <a href="/admin/products" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600 <?= $_SERVER['REQUEST_URI'] === '/admin/products' ? 'bg-orange-100 text-orange-600' : '' ?>">
                🏋️‍♂️ Products
            </a>
            <a href="/admin/orders" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600 <?= $_SERVER['REQUEST_URI'] === '/admin/orders' ? 'bg-orange-100 text-orange-600' : '' ?>">
                📦 Orders
            </a>
            <a href="/admin/users" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600 <?= $_SERVER['REQUEST_URI'] === '/admin/users' ? 'bg-orange-100 text-orange-600' : '' ?>">
                👥 Users
            </a>
            <div class="mt-auto border-t border-gray-200 pt-4">
                <a href="/auth/logout" class="block px-4 py-2 text-red-600 hover:bg-red-100">
                    🚪 Logout
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-x-hidden overflow-y-auto">
        <header class="bg-white shadow">
            <div class="px-4 py-6">
                <h1 class="text-3xl font-semibold text-gray-900">Dashboard Overview</h1>
            </div>
        </header>

        <main class="p-6">
            <!-- Action Buttons -->
            <div class="mb-6">
                <a href="/admin/products" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                    <span class="mr-2">🏋️‍♂️</span>
                    Manage Products
                </a>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                            🏋️‍♂️
                        </div>
                        <div class="ml-4">
                            <h2 class="text-gray-600">Total Products</h2>
                            <p class="text-2xl font-semibold"><?= $totalProducts ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Recent Orders</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if (isset($recentOrders) && !empty($recentOrders)) : ?>
                                    <?php foreach ($recentOrders as $order) : ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">#<?= $order['id'] ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?= $order['user_name'] ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">LKR <?= number_format($order['amount'], 2) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    <?php
                                                    $statusLabels = [
                                                        0 => 'Pending',
                                                        1 => 'Confirmed',
                                                        2 => 'Shipped',
                                                        3 => 'Delivered',
                                                        4 => 'Cancelled'
                                                    ];
                                                    echo $statusLabels[$order['status']] ?? 'Unknown';
                                                    ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?= $order['order_date'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No recent orders</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once '../views/common/footer.php'; ?> 