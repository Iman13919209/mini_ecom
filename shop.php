<?php require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$cid = (int) ($_GET['category'] ?? 0);
$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
$q = "SELECT p.* FROM products p WHERE p.status='Active'";
if ($cid)
  $q .= " AND p.category_id=$cid";
$q .= " ORDER BY p.id DESC";
$prods = mysqli_query($conn, $q);
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <div class="d-flex align-items-center mb-3">
      <form class="d-flex align-items-center" method="get">
        <select name="category" class="form-select me-2" onchange="this.form.submit()">
          <option value="0">All Categories</option>
          <?php while ($c = mysqli_fetch_assoc($cats)): ?>
            <option value="<?= $c['id'] ?>" <?= $cid == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
        <noscript><button class="btn btn-primary">Filter</button></noscript>
      </form>
    </div>
    <div class="row g-3">
      <?php while ($r = mysqli_fetch_assoc($prods)):
        $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT path FROM product_images WHERE product_id={$r['id']} LIMIT 1"))['path'] ?? ''; ?>
        <div class="col-md-3">
          <div class="product-card h-100">
            <?php if ($img): ?><img class="img-fluid mb-2" src="<?= $base_url . htmlspecialchars($img) ?>"><?php endif; ?>
            <h6><?= htmlspecialchars($r['name']) ?></h6>
            <div><?= price($r['base_price']) ?></div>
            <a class="btn btn-sm btn-primary mt-2" href="<?= $base_url ?>product.php?id=<?= $r['id'] ?>">View</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>

</html>