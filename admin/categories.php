<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if(is_post()){
  $name = sanitize($conn, $_POST['name'] ?? '');
  if($name!==''){
    $slug = slugify($name);
    mysqli_query($conn,"INSERT INTO categories(name,slug) VALUES('$name','$slug')");
  }
}
if(isset($_GET['del'])){
  $id=(int)$_GET['del'];
  mysqli_query($conn,"DELETE FROM categories WHERE id=$id");
  redirect('admin/categories.php');
}
$cats = mysqli_query($conn,"SELECT * FROM categories ORDER BY id");
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Categories</title></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3"><h4>Categories</h4><a href="<?php echo $base_url; ?>admin/index.php" class="btn btn-secondary">Back</a></div>
  <form method="post" class="row g-2 mb-4">
    <div class="col-md-6"><input class="form-control" name="name" placeholder="Category name" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
  </form>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th></th></tr></thead><tbody>
      <?php while($c=mysqli_fetch_assoc($cats)): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td><?= htmlspecialchars($c['slug']) ?></td>
          <td><a class="btn btn-sm btn-danger" onclick="return confirm('Delete?')" href="<?php echo $base_url; ?>admin/categories.php?del=<?= $c['id'] ?>">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>
