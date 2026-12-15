<?php
require 'config.php';
if (is_admin()) { header('Location: admin.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $s->execute([trim($_POST['username'] ?? '')]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'username' => $u['username']];
        flash('Welcome, ' . $u['username'] . '!');
        header('Location: admin.php'); exit;
    }
    usleep(400000);
    $error = 'Mali ang username o password.';
}

$title = 'Admin Login';
include 'header.php';
page_hero('Admin login', 'Para sa pag-add, edit, at delete ng Pokémon.');
?>
<main class="container py-5" style="max-width:440px">
  <form method="post" class="card card-accent p-4">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label class="form-label" for="username">Username</label>
    <input id="username" name="username" class="form-control mb-3" autocomplete="username" required autofocus>
    <label class="form-label" for="password">Password</label>
    <input id="password" name="password" type="password" class="form-control mb-4" autocomplete="current-password" required>
    <button class="btn btn-poke w-100">Log in</button>
    <?php if (default_pw_in_use($pdo, 'admin')): ?>
      <p class="small text-center mt-3 mb-0" style="color:var(--muted)">Default login: <code>admin</code> / <code>admin123</code></p>
    <?php endif; ?>
  </form>
</main>
<?php include 'footer.php';
