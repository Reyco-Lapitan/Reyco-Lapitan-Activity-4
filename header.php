<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Pokédex') ?> | Pokédex System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><span class="ball" aria-hidden="true"></span>Pokédex</a>
    <?php if (is_admin()): ?>
      <div class="dropdown">
        <button class="btn btn-yellow btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><?= e($_SESSION['user']['username']) ?></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="admin.php">Manage Pokémon</a></li>
          <li><a class="dropdown-item" href="form.php">Add Pokémon</a></li>
          <li><a class="dropdown-item" href="change_password.php">Change password</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><form method="post" action="logout.php" class="m-0"><?= csrf_field() ?><button class="dropdown-item">Log out</button></form></li>
        </ul>
      </div>
    <?php else: ?>
      <a href="login.php" class="btn btn-yellow btn-sm">Admin login</a>
    <?php endif; ?>
  </div>
</nav>
