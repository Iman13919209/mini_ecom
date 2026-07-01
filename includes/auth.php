<?php
require_once __DIR__."/functions.php";
session_start_safe();
function require_admin(){
  if(empty($_SESSION['admin_id'])){ redirect('admin/login.php'); }
}
?>
