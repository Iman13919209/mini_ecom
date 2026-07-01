<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$id = (int)($_POST['id'] ?? 0);
$name = sanitize($conn,$_POST['name'] ?? '');
$description = sanitize($conn,$_POST['description'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);
$base_price = (float)($_POST['base_price'] ?? 0);
$status = sanitize($conn,$_POST['status'] ?? 'Draft');
if($name==='' || $category_id===0){ die('Missing fields'); }
if($id){
  mysqli_query($conn,"UPDATE products SET name='$name', description='$description', category_id=$category_id, base_price=$base_price, status='$status' WHERE id=$id");
} else {
  mysqli_query($conn,"INSERT INTO products(name,description,category_id,base_price,status) VALUES('$name','$description',$category_id,$base_price,'$status')");
  $id = mysqli_insert_id($conn);
}
mysqli_query($conn,"DELETE FROM product_attribute_values WHERE product_id=$id");
if(isset($_POST['attr']) && is_array($_POST['attr'])){
  foreach($_POST['attr'] as $aid=>$vals){ foreach($vals as $vid){
    $aid=(int)$aid; $vid=(int)$vid;
    mysqli_query($conn,"INSERT INTO product_attribute_values(product_id,attribute_id,value_id) VALUES($id,$aid,$vid)");
  }}
}
$uploadDir = __DIR__.'/../uploads/images/';
if(!is_dir($uploadDir)) mkdir($uploadDir,0777,true);
if(!empty($_FILES['images']['name'][0])){
  mysqli_query($conn,"DELETE FROM product_images WHERE product_id=$id");
  $files = $_FILES['images'];
  for($i=0;$i<count($files['name']);$i++){
    if($files['error'][$i]==UPLOAD_ERR_OK){
      $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
      $fn = 'p_'.$id.'_'.uniqid().'.'.$ext;
      move_uploaded_file($files['tmp_name'][$i], $uploadDir.$fn);
      $rel = 'uploads/images/'.$fn; // no leading slash
      mysqli_query($conn,"INSERT INTO product_images(product_id,path) VALUES($id,'$rel')");
    }
  }
}
if(isset($_POST['variations'])){
  mysqli_query($conn,"DELETE FROM product_variations WHERE product_id=$id");
  foreach($_POST['variations'] as $v){
    $sku = sanitize($conn,$v['sku'] ?? '');
    $price = (float)($v['price'] ?? 0);
    $stock = (int)($v['stock'] ?? 0);
    $statusV = sanitize($conn,$v['status'] ?? 'Active');
    $combo = $v['combo'] ?? '';
    if($sku==='' || $price<0 || $stock<0 || $combo===''){ die('All variation fields are required'); }
    $comboEsc = sanitize($conn,$combo);
    mysqli_query($conn,"INSERT INTO product_variations(product_id,sku,combination_json,price,stock,status) VALUES($id,'$sku','$comboEsc',$price,$stock,'$statusV')");
  }
}
redirect('admin/products.php');
