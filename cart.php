<?php
require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/functions.php';
session_start_safe();
if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
if(is_post()){
  $action = $_POST['action'] ?? '';
  if($action==='add'){
    $pid = (int)$_POST['product_id']; $vid=(int)$_POST['variation_id']; $qty=max(1,(int)$_POST['qty']);
    if(!$vid){ die('Variation is required.'); }
    $v = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM product_variations WHERE id=$vid AND product_id=$pid AND status='Active'"));
    if(!$v || $v['stock']<=0){ die('Selected variation is unavailable.'); }
    $key = $pid.'_'.$vid;
    if(isset($_SESSION['cart'][$key])) $_SESSION['cart'][$key]['qty'] += $qty;
    else $_SESSION['cart'][$key] = ['product_id'=>$pid,'variation_id'=>$vid,'qty'=>$qty,'price'=>$v['price']];
  }elseif($action==='update'){
    foreach($_POST['qty'] as $key=>$q){ $_SESSION['cart'][$key]['qty']=max(1,(int)$q); }
  }elseif($action==='remove'){
    $key=$_POST['key']; unset($_SESSION['cart'][$key]);
  }
  redirect('cart.php');
}
function cart_total(){ $t=0; foreach($_SESSION['cart'] as $it){ $t += $it['qty']*$it['price']; } return $t; }
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container">
  <a class="navbar-brand" href="<?php echo $base_url; ?>">Mini E-com</a>
</div></nav>
<div class="container py-4">
  <h3>Cart</h3>
  <form method="post">
    <input type="hidden" name="action" value="update">
    <table class="table table-bordered">
      <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
        <?php if(empty($_SESSION['cart'])): ?>
          <tr><td colspan="5" class="text-center">Cart is empty</td></tr>
        <?php else: foreach($_SESSION['cart'] as $key=>$it):
          $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM products WHERE id={$it['product_id']}"));
          $v = mysqli_fetch_assoc(mysqli_query($conn,"SELECT combination_json FROM product_variations WHERE id={$it['variation_id']}"));
          $comb = json_decode($v['combination_json'], true);
          $parts=[]; foreach($comb as $aid=>$vid){
            $an = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM attributes WHERE id=$aid"))['name'];
            $vn = mysqli_fetch_assoc(mysqli_query($conn,"SELECT value FROM attribute_values WHERE id=$vid"))['value'];
            $parts[] = $an.': '.$vn;
          }
        ?>
          <tr>
            <td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small><?= htmlspecialchars(implode(' | ',$parts)) ?></small></td>
            <td><?= price($it['price']) ?></td>
            <td style="width:140px;"><input class="form-control" type="number" name="qty[<?= $key ?>]" min="1" value="<?= $it['qty'] ?>"></td>
            <td><?= price($it['qty']*$it['price']) ?></td>
            <td>
              <form method="post" action="<?php echo $base_url; ?>cart.php">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="key" value="<?= $key ?>">
                <button class="btn btn-sm btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div class="d-flex justify-content-between">
      <a class="btn btn-outline-secondary" href="<?php echo $base_url; ?>shop.php">Continue Shopping</a>
      <div>
        <strong>Total: <?= price(cart_total()) ?></strong>
        <button class="btn btn-primary ms-2">Update Cart</button>
        <a class="btn btn-success ms-2" href="<?php echo $base_url; ?>checkout.php">Checkout</a>
      </div>
    </div>
  </form>
</div>
</body></html>
