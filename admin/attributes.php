<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if(isset($_POST['attr_name'])){
  $name = sanitize($conn, $_POST['attr_name']);
  if($name!=='') mysqli_query($conn,"INSERT INTO attributes(name) VALUES('$name')");
}
if(isset($_GET['del_attr'])){
  $id=(int)$_GET['del_attr'];
  mysqli_query($conn,"DELETE FROM attribute_values WHERE attribute_id=$id");
  mysqli_query($conn,"DELETE FROM attributes WHERE id=$id");
  redirect('admin/attributes.php');
}
if(isset($_POST['value_name'])){
  $aid=(int)$_POST['attribute_id'];
  $v = sanitize($conn, $_POST['value_name']);
  if($v!=='') mysqli_query($conn,"INSERT INTO attribute_values(attribute_id,value) VALUES($aid,'$v')");
}
if(isset($_GET['del_val'])){
  $id=(int)$_GET['del_val'];
  mysqli_query($conn,"DELETE FROM attribute_values WHERE id=$id");
  redirect('admin/attributes.php');
}
$attrs = mysqli_query($conn,"SELECT * FROM attributes ORDER BY id DESC");
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Attributes</title></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3"><h4>Attributes</h4><a href="<?php echo $base_url; ?>admin/index.php" class="btn btn-secondary">Back</a></div>
  <form method="post" class="row g-2 mb-4">
    <div class="col-md-6"><input class="form-control" name="attr_name" placeholder="Attribute (Size, Color)" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
  </form>
  <?php while($a=mysqli_fetch_assoc($attrs)): ?>
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <strong><?= htmlspecialchars($a['name']) ?></strong>
        <a class="btn btn-sm btn-danger" onclick="return confirm('Delete attribute & values?')" href="<?php echo $base_url; ?>admin/attributes.php?del_attr=<?= $a['id'] ?>">Delete</a>
      </div>
      <div class="card-body">
        <form method="post" class="row g-2 mb-3">
          <input type="hidden" name="attribute_id" value="<?= $a['id'] ?>">
          <div class="col-md-4"><input name="value_name" class="form-control" placeholder="Add value (e.g., Red, M)"></div>
          <div class="col-md-2"><button class="btn btn-outline-primary w-100">Add Value</button></div>
        </form>
        <ul class="list-group">
          <?php $vals=mysqli_query($conn,"SELECT * FROM attribute_values WHERE attribute_id={$a['id']} ORDER BY id DESC");
            while($v=mysqli_fetch_assoc($vals)): ?>
              <li class="list-group-item d-flex justify-content-between"><?= htmlspecialchars($v['value']) ?>
                <a class="btn btn-sm btn-outline-danger" href="<?php echo $base_url; ?>admin/attributes.php?del_val=<?= $v['id'] ?>">Delete</a></li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
  <?php endwhile; ?>
</div>
</body></html>
