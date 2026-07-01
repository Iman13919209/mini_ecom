<?php
require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/functions.php';
session_start_safe();
if(empty($_SESSION['cart'])){ redirect('cart.php'); }
$total = 0; foreach($_SESSION['cart'] as $it){ $total += $it['qty']*$it['price']; }
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container">
  <a class="navbar-brand" href="<?php echo $base_url; ?>">Mini E-com</a>
</div></nav>
<div class="container py-4">
  <h3>Checkout (COD)</h3>
  <form method="post" action="<?php echo $base_url; ?>place_order.php" class="row g-3">
    <div class="col-md-6"><label class="form-label">Full Name</label><input name="name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
    <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" required></textarea></div>
    <div class="col-md-6"><label class="form-label">City</label><input name="city" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Pincode</label><input name="pincode" class="form-control"></div>
    <div class="col-12 d-flex justify-content-between align-items-center">
      <strong>Total: <?= price($total) ?></strong>
      <button class="btn btn btn-success">Place Order (COD)</button>
    </div>
  </form>
</div>
</body></html>
