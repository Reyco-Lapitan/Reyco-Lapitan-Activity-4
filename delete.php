<?php
require 'config.php';
require_admin();
$back = ($_POST['back'] ?? '') === 'admin.php' ? 'admin.php' : 'index.php';

// DELETE (POST + CSRF token only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($id = (int)($_POST['id'] ?? 0))) {
    csrf_check();
    $s = $pdo->prepare('SELECT image_url FROM pokemon WHERE id = ?');
    $s->execute([$id]);
    if ($row = $s->fetch()) {
        $pdo->prepare('DELETE FROM pokemon WHERE id = ?')->execute([$id]);
        delete_local_image($row['image_url']);   // tanggalin din ang uploaded file
        flash('Pokémon deleted.');
    }
}
header('Location: ' . $back);
