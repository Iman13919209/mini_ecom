<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
session_start_safe();
if(!empty($_SESSION['admin_id'])) redirect('admin/index.php');
$err='';
if(is_post()){
  $email = sanitize($conn, $_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $q = mysqli_query($conn, "SELECT id,password FROM admins WHERE email='$email' LIMIT 1");
  if($q && mysqli_num_rows($q)==1){
    $row = mysqli_fetch_assoc($q);
    if($pass == $row['password']){
      $_SESSION['admin_id'] = $row['id'];
      redirect('admin/index.php');
    }
  }
  $err='Invalid credentials';
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container"><div class="row justify-content-center">
<div class="col-md-4"><div class="card shadow">
<div class="card-body">
  <h4 class="mb-3">Admin Login</h4>
  <?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required ></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required ></div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
</div></div></div>
</div></div>
</body></html>
