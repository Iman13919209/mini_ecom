<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if(isset($_GET['del'])){
  $id=(int)$_GET['del'];
  mysqli_query($conn,"DELETE FROM product_variations WHERE product_id=$id");
  mysqli_query($conn,"DELETE FROM product_images WHERE product_id=$id");
  mysqli_query($conn,"DELETE FROM products WHERE id=$id");
  redirect('admin/products.php');
}
if(isset($_GET['status']) && isset($_GET['id'])){
  $id=(int)$_GET['id']; $st=sanitize($conn,$_GET['status']);
  mysqli_query($conn,"UPDATE products SET status='$st' WHERE id=$id");
  redirect('admin/products.php');
}
$prods = mysqli_query($conn,"SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id");
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Products</title></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>Products</h4>
    <div>
      <a href="<?php echo $base_url; ?>admin/product_form.php" class="btn btn-primary">Add Product</a>
      <a href="<?php echo $base_url; ?>admin/index.php" class="btn btn-secondary">Back</a>
    </div>
  </div>
  <table class="table table-hover">
    <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Base Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php while($p=mysqli_fetch_assoc($prods)): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['category'] ?? '-') ?></td>
          <td><?= price($p['base_price']) ?></td>
          <td>
            <div class="btn-group">
              <a class="btn btn-sm btn-outline-secondary m-1" href="<?php echo $base_url; ?>admin/products.php?id=<?= $p['id'] ?>&status=Draft">Draft</a>
              <a class="btn btn-sm btn-outline-success m-1" href="<?php echo $base_url; ?>admin/products.php?id=<?= $p['id'] ?>&status=Active">Active</a>
              <a class="btn btn-sm btn-outline-warning m-1" href="<?php echo $base_url; ?>admin/products.php?id=<?= $p['id'] ?>&status=Out%20of%20Stock">Out of Stock</a>
            </div>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo $base_url; ?>admin/product_form.php?id=<?= $p['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete product?')" href="<?php echo $base_url; ?>admin/products.php?del=<?= $p['id'] ?>">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>
