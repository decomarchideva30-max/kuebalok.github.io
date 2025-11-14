<?php
require_once __DIR__ . '/../../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username']; $pass = $_POST['password'];
  if ($user === 'admin' && $pass === '12345') { $_SESSION['admin'] = true; header('Location: dashboard.php'); exit; } else { $error = 'Username atau password salah'; }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="d-flex align-items-center justify-content-center vh-100" style="background-color:#D2B48C;">
  <div class="card p-4" style="width:360px;"><h4 class="text-center mb-3" style="color:#4B2E05;">Admin Kue Balok</h4><?php if(!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
  <form method="post"><div class="mb-3"><input type="text" name="username" placeholder="Username" class="form-control" required></div><div class="mb-3"><input type="password" name="password" placeholder="Password" class="form-control" required></div><button class="btn btn-primary w-100">Login</button></form></div>
</body></html>