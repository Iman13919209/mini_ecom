<?php require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/functions.php'; $id=(int)($_GET['id']??0); ?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Thank You</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container py-5 text-center">
  <h2>Thank you for your order!</h2>
  <p>Your Order ID is <strong>#<?= $id ?></strong>.</p>
  <a class="btn btn-primary" href="<?php echo $base_url; ?>">Back to Home</a>
</div>
</body></html>
