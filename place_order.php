<?php
require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/functions.php';
session_start_safe();
if(empty($_SESSION['cart'])){ redirect('cart.php'); }
$name=sanitize($conn,$_POST['name']??''); $email=sanitize($conn,$_POST['email']??''); $phone=sanitize($conn,$_POST['phone']??'');
$address=sanitize($conn,$_POST['address']??''); $city=sanitize($conn,$_POST['city']??''); $pincode=sanitize($conn,$_POST['pincode']??'');
if($name==='' || $email==='' || $address===''){ die('Missing required fields'); }
$total=0; foreach($_SESSION['cart'] as $it){ $total += $it['qty']*$it['price']; }
mysqli_query($conn,"INSERT INTO orders(customer_name,customer_email,customer_phone,address,city,pincode,grand_total) VALUES('$name','$email','$phone','$address','$city','$pincode',$total)");
$oid = mysqli_insert_id($conn);
foreach($_SESSION['cart'] as $it){
  $pid=(int)$it['product_id']; $vid=(int)$it['variation_id']; $qty=(int)$it['qty']; $price=(float)$it['price'];
  mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,variation_id,qty,price) VALUES($oid,$pid,$vid,$qty,$price)");
  mysqli_query($conn,"UPDATE product_variations SET stock = GREATEST(stock - $qty, 0) WHERE id=$vid");
  $v = mysqli_fetch_assoc(mysqli_query($conn,"SELECT stock FROM product_variations WHERE id=$vid"));
  if($v && (int)$v['stock']==0){ mysqli_query($conn,"UPDATE product_variations SET status='Hidden' WHERE id=$vid"); }
}
$_SESSION['cart']=[];
redirect('thankyou.php?id='.$oid);
