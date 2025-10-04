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
            <a href="/admin/dashboard" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600">
                📊 Dashboard
            </a>
            <a href="/admin/products" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600">
                🏋️‍♂️ Products
            </a>
            <a href="/admin/orders" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600 bg-orange-100 text-orange-600">
                📦 Orders
            </a>
            <a href="/admin/users" class="block px-4 py-2 text-gray-600 hover:bg-orange-100 hover:text-orange-600">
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
                <h1 class="text-3xl font-semibold text-gray-900">Orders Management</h1>
            </div>
        </header>

        <main class="p-6">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <?= $_SESSION['message'] ?>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <?= $_SESSION['error'] ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Orders Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (isset($orders) && !empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">#<?= $order['id'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= $order['customer_name'] ?></td>
                                    <td class="px-6 py-4">
                                        <ul class="list-disc list-inside">
                                            <?php foreach ($order['items'] as $item): ?>
                                                <li><?= $item['quantity'] ?>x <?= $item['product_name'] ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">LKR <?= number_format($order['total'], 2) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <select onchange="updateOrderStatus(<?= $order['id'] ?>, this.value)" class="rounded-md border-gray-300 shadow-sm focus:border-orange-300 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
                                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= $order['created_at'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewOrderDetails(<?= htmlspecialchars(json_encode($order)) ?>)" class="text-orange-600 hover:text-orange-900">View Details</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No orders found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Order Details Modal -->
<div id="orderDetailsModal" class="hidden fixed z-10 inset-0 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Order Details</h3>
                <div id="orderDetailsContent"></div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" onclick="document.getElementById('orderDetailsModal').classList.add('hidden')" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function updateOrderStatus(orderId, status) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/orders/update-status';
    
    const orderIdInput = document.createElement('input');
    orderIdInput.type = 'hidden';
    orderIdInput.name = 'order_id';
    orderIdInput.value = orderId;
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    
    form.appendChild(orderIdInput);
    form.appendChild(statusInput);
    document.body.appendChild(form);
    form.submit();
}

function viewOrderDetails(order) {
    const content = document.getElementById('orderDetailsContent');
    content.innerHTML = `
        <div class="space-y-4">
            <div>
                <h4 class="font-semibold">Customer Information</h4>
                <p>Name: ${order.customer_name}</p>
                <p>Email: ${order.customer_email}</p>
                <p>Phone: ${order.customer_phone}</p>
            </div>
            <div>
                <h4 class="font-semibold">Shipping Address</h4>
                <p>${order.shipping_address}</p>
            </div>
            <div>
                <h4 class="font-semibold">Order Items</h4>
                <ul class="list-disc list-inside">
                    ${order.items.map(item => `
                        <li>${item.quantity}x ${item.product_name} - LKR ${(item.price * item.quantity).toFixed(2)}</li>
                    `).join('')}
                </ul>
            </div>
            <div>
                <h4 class="font-semibold">Order Summary</h4>
                <p>Subtotal: LKR ${order.subtotal.toFixed(2)}</p>
                <p>Shipping: LKR ${order.shipping_fee.toFixed(2)}</p>
                <p class="font-bold">Total: LKR ${order.total.toFixed(2)}</p>
            </div>
            <div>
                <h4 class="font-semibold">Additional Information</h4>
                <p>Order Date: ${order.created_at}</p>
                <p>Status: ${order.status}</p>
                <p>Payment Method: ${order.payment_method}</p>
            </div>
        </div>
    `;
    document.getElementById('orderDetailsModal').classList.remove('hidden');
}
</script>

<?php require_once '../views/common/footer.php'; ?> 