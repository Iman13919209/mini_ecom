<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$product=null;
if($id){ $r=mysqli_query($conn,"SELECT * FROM products WHERE id=$id"); $product=mysqli_fetch_assoc($r); }
$cats = mysqli_query($conn,"SELECT * FROM categories ORDER BY name");
$sel_vals=[];
if($id){
  $vals=mysqli_query($conn,"SELECT pav.attribute_id, pav.value_id FROM product_attribute_values pav WHERE pav.product_id=$id");
  while($v=mysqli_fetch_assoc($vals)){ $sel_vals[$v['attribute_id']][]=$v['value_id']; }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title><?= $id? 'Edit':'Add' ?> Product</title></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between mb-3">
    <h4><?= $id? 'Edit':'Add' ?> Product</h4>
    <a href="<?php echo $base_url; ?>admin/products.php" class="btn btn-secondary">Back</a>
  </div>
  <form action="<?php echo $base_url; ?>admin/save_product.php" method="post" enctype="multipart/form-data" id="productForm">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Name</label>
        <input name="name" class="form-control" required value="<?= htmlspecialchars($product['name'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
          <option value="">Choose...</option>
          <?php while($c=mysqli_fetch_assoc($cats)): ?>
            <option value="<?= $c['id'] ?>" <?= (($product['category_id'] ?? 0)==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endwhile; ?>
        </select></div>
      <div class="col-md-3"><label class="form-label">Base Price</label>
        <input type="number" min="0" step="0.01" name="base_price" class="form-control" required value="<?= htmlspecialchars($product['base_price'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Status</label>
        <?php $st=$product['status'] ?? 'Draft'; ?>
        <select name="status" class="form-select" required>
          <option <?= $st==='Draft'?'selected':'' ?>>Draft</option>
          <option <?= $st==='Active'?'selected':'' ?>>Active</option>
          <option <?= $st==='Out of Stock'?'selected':'' ?>>Out of Stock</option>
        </select></div>
      <div class="col-md-6"><label class="form-label">Images (multiple)</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" multiple <?= $id? '':'required' ?>></div>
      <div class="col-12">
        <h5 class="mt-3">Select Attributes</h5>
        <?php $attrs2=mysqli_query($conn,"SELECT * FROM attributes ORDER BY name"); while($a=mysqli_fetch_assoc($attrs2)): ?>
          <div class="mb-2"><strong><?= htmlspecialchars($a['name']) ?>:</strong>
            <?php $vals=mysqli_query($conn,"SELECT * FROM attribute_values WHERE attribute_id={$a['id']} ORDER BY value");
              while($v=mysqli_fetch_assoc($vals)){
                $checked = in_array($v['id'], $sel_vals[$a['id']] ?? []) ? 'checked' : '';
                echo '<label class="ms-2"><input type="checkbox" name="attr['.$a['id'].'][]" value="'.$v['id'].'" '.$checked.'> '.htmlspecialchars($v['value']).'</label>';
              } ?>
          </div>
        <?php endwhile; ?>
        <button type="button" id="genBtn" class="btn btn-outline-primary btn-sm">Generate Variations</button>
      </div>
      <div class="col-12"><div id="variationsBox" class="table-responsive"></div></div>
      <div class="col-12 text-end"><button class="btn btn-success">Save Product</button></div>
    </div>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#genBtn').on('click', function(){
  $.post('<?php echo $base_url; ?>admin/generate_variations.php', $('#productForm').serialize(), function(html){
    $('#variationsBox').html(html);
  });
});
</script>
</body></html>
