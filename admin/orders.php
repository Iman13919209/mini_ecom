<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$orders = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Orders</title></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3"><h4>Orders</h4><a href="<?php echo $base_url; ?>admin/index.php" class="btn btn-secondary">Back</a></div>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php while($o=mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td>#<?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['customer_name']) ?><br><small><?= htmlspecialchars($o['customer_email']) ?></small></td>
          <td><?= price($o['grand_total']) ?></td>
          <td><?= $o['created_at'] ?></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?php echo $base_url; ?>orders/invoice.php?id=<?= $o['id'] ?>">Invoice</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>
