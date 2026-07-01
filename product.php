<?php
require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/functions.php';
session_start_safe();
$id = (int)($_GET['id'] ?? 0);
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id AND status='Active'"));
if(!$p){ die('Product not found'); }
$imgs = mysqli_query($conn,"SELECT path FROM product_images WHERE product_id=$id");
$vars = mysqli_query($conn,"SELECT * FROM product_variations WHERE product_id=$id AND stock>0 AND status='Active'");
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($p['name']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container">
  <a class="navbar-brand" href="<?= $base_url ?>">Mini E-com</a>
  <div class="ms-auto"><a class="btn btn-outline-light" href="<?= $base_url ?>cart.php">Cart</a></div>
</div></nav>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <?php while($im=mysqli_fetch_assoc($imgs)): ?>
        <img class="img-fluid mb-2" src="<?= $base_url.htmlspecialchars($im['path']) ?>" alt="">
      <?php endwhile; ?>
    </div>
    <div class="col-md-7">
      <h3><?= htmlspecialchars($p['name']) ?></h3>
      <div class="mb-2"><?= price($p['base_price']) ?></div>
      <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
      <form method="post" action="<?= $base_url ?>cart.php">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Choose a variation</label>
          <select name="variation_id" class="form-select" required>
            <option value="">Select...</option>
            <?php while($v=mysqli_fetch_assoc($vars)):
              $comb = json_decode($v['combination_json'], true);
              $parts=[]; foreach($comb as $aid=>$vid){
                $an = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM attributes WHERE id=$aid"))['name'];
                $vn = mysqli_fetch_assoc(mysqli_query($conn,"SELECT value FROM attribute_values WHERE id=$vid"))['value'];
                $parts[] = $an.': '.$vn;
              } $label = implode(' | ', $parts); ?>
              <option value="<?= $v['id'] ?>"><?= htmlspecialchars($label) ?> — <?= price($v['price']) ?> (Stock: <?= $v['stock'] ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Quantity</label>
          <input type="number" min="1" name="qty" class="form-control" value="1" required>
        </div>
        <button class="btn btn-primary">Add to Cart</button>
      </form>
    </div>
  </div>
</div>
</body></html>
