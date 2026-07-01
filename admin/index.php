<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo $base_url; ?>admin/index.php">Mini E‑Com Admin</a>
    <div class="d-flex">
      <a href="<?php echo $base_url; ?>admin/categories.php" class="btn btn-outline-light me-2">Categories</a>
      <a href="<?php echo $base_url; ?>admin/attributes.php" class="btn btn-outline-light me-2">Attributes</a>
      <a href="<?php echo $base_url; ?>admin/products.php" class="btn btn-outline-light me-2">Products</a>
      <a href="<?php echo $base_url; ?>admin/orders.php" class="btn btn-outline-light me-2">Orders</a>
      <a href="<?php echo $base_url; ?>admin/logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <h3>Welcome Admin!</h3>
  <!-- <p class="text-muted">This dashboard includes a 5‑minute sales alert.</p> -->
</div>
<script src="<?php echo $base_url; ?>assets/js/admin.js"></script>
</body></html>
