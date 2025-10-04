<?php require_once 'common/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Order Details #<?= htmlspecialchars($order['id']) ?></h2>
                <a href="/orders" class="btn btn-secondary">Back to Orders</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
                            <p><strong>Status:</strong> 
                                <?php
                                $statusLabels = [
                                    0 => '<span class="badge bg-warning">Pending</span>',
                                    1 => '<span class="badge bg-success">Confirmed</span>',
                                    2 => '<span class="badge bg-info">Shipped</span>',
                                    3 => '<span class="badge bg-primary">Delivered</span>',
                                    4 => '<span class="badge bg-danger">Cancelled</span>'
                                ];
                                echo $statusLabels[$order['status']] ?? 'Unknown';
                                ?>
                            </p>
                            <p><strong>Total Amount:</strong> $<?= number_format($order['amount'], 2) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Customer Name:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
                            <p><strong>Customer Email:</strong> <?= htmlspecialchars($order['user_email']) ?></p>
                            <p><strong>Customer Phone:</strong> <?= htmlspecialchars($order['user_phone']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($shipping): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Tracking Number:</strong> <?= htmlspecialchars($shipping['tracking_number']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($shipping['street']) ?></p>
                    <p><strong>City:</strong> <?= htmlspecialchars($shipping['city']) ?></p>
                    <p><strong>State:</strong> <?= htmlspecialchars($shipping['state']) ?></p>
                    <p><strong>Postal Code:</strong> <?= htmlspecialchars($shipping['postal_code']) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($payment): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment['payment_method']) ?></p>
                    <p><strong>Payment Date:</strong> <?= htmlspecialchars($payment['payment_date']) ?></p>
                    <p><strong>Amount Paid:</strong> $<?= number_format($payment['amount'], 2) ?></p>
                    <p><strong>Status:</strong> 
                        <?= $payment['status'] ? 
                            '<span class="badge bg-success">Paid</span>' : 
                            '<span class="badge bg-warning">Pending</span>' ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= htmlspecialchars($item['quantity']) ?></td>
                                    <td>$<?= number_format($item['price'], 2) ?></td>
                                    <td>$<?= number_format($item['total'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>$<?= number_format($order['amount'], 2) ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <?php if ($order['status'] == 0): ?>
            <div class="mt-4">
                <form action="/orders/update-status" method="POST" class="d-inline">
                    <input type="hidden" name="id" value="<?= $order['id'] ?>">
                    <input type="hidden" name="status" value="1">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Confirm Order
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'common/footer.php'; ?> 