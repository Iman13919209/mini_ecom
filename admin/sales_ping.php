<?php
require_once __DIR__.'/../config/db.php';
header('Content-Type: application/json');
$five = date('Y-m-d H:i:s', time()-300);
$r = mysqli_query($conn,"SELECT COALESCE(SUM(grand_total),0) AS total FROM orders WHERE created_at >= '$five'");
$row = mysqli_fetch_assoc($r);
$total = (float)$row['total'];
$out = ['popup'=>false,'message'=>''];
if($total == 0){
  $out = ['popup'=>true,'message'=>'No sales in the last 5 minutes.'];
}else if($total < 5000){
  $out = ['popup'=>true,'message'=>'Sales are less than 5k in the last 5 minutes.'];
}
echo json_encode($out);
