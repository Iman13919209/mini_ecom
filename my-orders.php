<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/functions.php';

session_start_safe();

$orders = [];
$items = [];
$phone = '';
$selected_order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitize($conn, $_POST['phone'] ?? '');

    if ($phone) {
        // Get all orders for this phone number
        $q = mysqli_query($conn, "SELECT * FROM orders WHERE customer_phone='$phone' ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($q)) {
            $orders[] = $row;
        }

        // If user clicked "View Items"
        if (isset($_POST['view_order_id'])) {
            $oid = (int)$_POST['view_order_id'];
            $oq = mysqli_query($conn,"SELECT * FROM orders WHERE id=$oid AND customer_phone='$phone' LIMIT 1");

            if ($oq && mysqli_num_rows($oq) === 1) {
                $selected_order = mysqli_fetch_assoc($oq);

                $items = mysqli_query($conn, "
                    SELECT oi.*, p.name, pv.combination_json
                    FROM order_items oi
                    LEFT JOIN products p ON p.id=oi.product_id
                    LEFT JOIN product_variations pv ON pv.id=oi.variation_id
                    WHERE oi.order_id=$oid
                ");
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_url; ?>">Mini E-com</a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="mb-3">My Orders</h3>

    <form method="post" class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label">Enter Phone Number</label>
            <input type="text" name="phone" class="form-control" required value="<?php echo htmlspecialchars($phone); ?>">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">Search Orders</button>
        </div>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($orders)): ?>
        <div class="alert alert-danger">No orders found for this phone number.</div>
    <?php endif; ?>

    <?php if (!empty($orders)): ?>
        <h5>Your Orders</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td><?php echo price($o['grand_total']); ?></td>
                        <td><?php echo $o['created_at']; ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                                <input type="hidden" name="view_order_id" value="<?php echo $o['id']; ?>">
                                <button class="btn btn-sm btn-success">View Items</button>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo $base_url; ?>orders/invoice.php?id=<?php echo $o['id']; ?>">Invoice</a>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($selected_order): ?>
        <div class="card shadow mt-4">
            <div class="card-body">
                <h4>Order #<?php echo $selected_order['id']; ?></h4>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($selected_order['customer_name']); ?></p>
                <p><strong>Total:</strong> <?php echo price($selected_order['grand_total']); ?></p>
            </div>
        </div>

        <h5 class="mt-3">Items in this order:</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Variation</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($it = mysqli_fetch_assoc($items)): ?>
                    <?php
                        $comb = json_decode($it['combination_json'], true);
                        $parts = [];
                        foreach ($comb as $aid => $vid) {
                            $an = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM attributes WHERE id=$aid"))['name'];
                            $vn = mysqli_fetch_assoc(mysqli_query($conn,"SELECT value FROM attribute_values WHERE id=$vid"))['value'];
                            $parts[] = "$an: $vn";
                        }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($it['name']); ?></td>
                        <td><?php echo htmlspecialchars(implode(" | ", $parts)); ?></td>
                        <td><?php echo price($it['price']); ?></td>
                        <td><?php echo $it['qty']; ?></td>
                        <td><?php echo price($it['qty'] * $it['price']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

</body>
</html>
