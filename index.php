<?php require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php'; ?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mini E-com</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo $base_url; ?>assets/css/style.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="<?php echo $base_url; ?>">Mini E-com</a>
      <div class="ms-auto"><a class="btn btn-outline-light" href="<?php echo $base_url; ?>cart.php">Cart</a></div>
      <a class="btn btn-outline-light me-2" href="<?php echo $base_url; ?>my-orders.php">My Orders</a>

    </div>
  </nav>
  <div class="container py-4">
    <h3 class="mb-3">Latest Products</h3>
    <div class="row g-3">
      <?php
      $p = mysqli_query($conn, "SELECT id,name,base_price FROM products WHERE status='Active' ORDER BY id DESC LIMIT 4");
      while ($r = mysqli_fetch_assoc($p)) {
        $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT path FROM product_images WHERE product_id={$r['id']} LIMIT 1"))['path'] ?? '';
        echo '<div class="col-md-3"><div class="product-card h-100">';
        if ($img)
          echo '<img src="' . $base_url . htmlspecialchars($img) . '" class="img-fluid mb-2" alt="">';
        echo '<h6>' . htmlspecialchars($r['name']) . '</h6>';
        echo '<div>' . price($r['base_price']) . '</div>';
        echo '<a class="btn btn-sm btn-primary mt-2" href="' . $base_url . 'product.php?id=' . $r['id'] . '">View</a>';
        echo '</div></div>';
      }
      ?>
    </div>
    <hr class="my-4">
    <a class="btn btn-outline-secondary" href="<?php echo $base_url; ?>shop.php">Go to Shop</a>
  </div>
</body>

</html>