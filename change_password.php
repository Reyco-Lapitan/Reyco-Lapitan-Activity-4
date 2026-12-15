<?php
require 'config.php';
require_admin();

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $cur = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $con = $_POST['confirm'] ?? '';

    $s = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $s->execute([$_SESSION['user']['id']]);
    $u = $s->fetch();

    if (!$u || !password_verify($cur, $u['password'])) $err['current'] = 'Mali ang kasalukuyang password.';
    if (strlen($new) < 8) $err['new'] = 'Hindi bababa sa 8 characters.';
    elseif ($new === $cur) $err['new'] = 'Dapat iba sa kasalukuyang password.';
    if ($new !== $con) $err['confirm'] = 'Hindi magkapareho ang dalawang password.';

    if (!$err) {
        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $u['id']]);
        session_regenerate_id(true);
        flash('Napalitan na ang password mo.');
        header('Location: admin.php'); exit;
    }
}

function inv($k) { global $err; return isset($err[$k]) ? ' is-invalid' : ''; }
function msg($k) { global $err; return isset($err[$k]) ? '<div class="invalid-feedback">' . e($err[$k]) . '</div>' : ''; }

$title = 'Change Password';
include 'header.php';
page_hero('Change password', 'Naka-login bilang ' . $_SESSION['user']['username']);
?>
<main class="container mt-4" style="max-width:520px">
  <form method="post" class="card card-accent p-3 p-md-4" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="current">Kasalukuyang password</label>
      <input type="password" id="current" name="current" class="form-control pw<?= inv('current') ?>" autocomplete="current-password" required><?= msg('current') ?></div>
    <div class="mb-3"><label class="form-label" for="new">Bagong password</label>
      <input type="password" id="new" name="new" class="form-control pw<?= inv('new') ?>" autocomplete="new-password" minlength="8" required><?= msg('new') ?>
      <div class="form-text">Hindi bababa sa 8 characters.</div></div>
    <div class="mb-3"><label class="form-label" for="confirm">Ulitin ang bagong password</label>
      <input type="password" id="confirm" name="confirm" class="form-control pw<?= inv('confirm') ?>" autocomplete="new-password" required><?= msg('confirm') ?></div>
    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" id="show"><label class="form-check-label" for="show">Show passwords</label>
    </div>
    <div class="d-flex gap-2 justify-content-end">
      <a href="admin.php" class="btn btn-ink">Cancel</a>
      <button class="btn btn-poke px-4">Save password</button>
    </div>
  </form>
</main>
<?php
$extraJs = "<script>
document.getElementById('show').addEventListener('change', function () {
  document.querySelectorAll('.pw').forEach(function (i) { i.type = this.checked ? 'text' : 'password'; }, this);
});
</script>";
include 'footer.php';
