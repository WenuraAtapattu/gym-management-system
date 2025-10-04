<?php require_once 'common/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2>Orders</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['id']) ?></td>
                                <td><?= htmlspecialchars($item['user_name']) ?></td>
                                <td><?= htmlspecialchars($item['order_date']) ?></td>
                                <td>$<?= number_format($item['amount'], 2) ?></td>
                                <td>
                                    <?php
                                    $status = '';
                                    switch($item['status']) {
                                        case 0:
                                            $status = '<span class="badge bg-warning">Pending</span>';
                                            break;
                                        case 1:
                                            $status = '<span class="badge bg-success">Confirmed</span>';
                                            break;
                                        case 2:
                                            $status = '<span class="badge bg-info">Shipped</span>';
                                            break;
                                        case 3:
                                            $status = '<span class="badge bg-primary">Delivered</span>';
                                            break;
                                        case 4:
                                            $status = '<span class="badge bg-danger">Cancelled</span>';
                                            break;
                                    }
                                    echo $status;
                                    ?>
                                </td>
                                <td>
                                    <a href="/orders/view?id=<?= $item['id'] ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <?php if ($item['status'] == 0): ?>
                                        <form action="/orders/update-status" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <input type="hidden" name="status" value="1">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Confirm
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'common/footer.php'; ?> 