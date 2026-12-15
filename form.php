<?php
require 'config.php';
require_admin();
$fields = ['dex_no','name','type','hp','attack','defense','image_url','description'];
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = array_fill_keys($fields, '');
$d['hp'] = $d['attack'] = $d['defense'] = 50;
$old = '';

if ($id) { // load existing record for editing
    $s = $pdo->prepare('SELECT * FROM pokemon WHERE id = ?');
    $s->execute([$id]);
    $row = $s->fetch();
    if (!$row) { flash('Hindi nahanap ang Pokémon.', 'danger'); header('Location: admin.php'); exit; }
    $d = array_intersect_key($row, array_flip($fields));
    $old = (string)$row['image_url'];
}

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($fields as $f) $d[$f] = trim($_POST[$f] ?? '');

    if (!ctype_digit($d['dex_no']) || $d['dex_no'] < 1 || $d['dex_no'] > 2000) $err['dex_no'] = 'Dex number: 1 hanggang 2000.';
    if ($d['name'] === '' || mb_strlen($d['name']) > 50) $err['name'] = 'Name is required (max 50 characters).';
    if (!in_array($d['type'], TYPES, true)) $err['type'] = 'Pumili ng type.';
    foreach (['hp','attack','defense'] as $f)
        if (!ctype_digit($d[$f]) || $d[$f] < 1 || $d[$f] > 255) $err[$f] = 'Value: 1 hanggang 255.';
    if ($d['image_url'] !== '' && !preg_match('#^https?://#i', $d['image_url']) && !preg_match(LOCAL_IMG_RE, $d['image_url']))
        $err['image_url'] = 'Dapat nagsisimula sa http:// o https://';
    if (mb_strlen($d['description']) > 500) $err['description'] = 'Max 500 characters.';

    // Upload (mas mataas ang priority kaysa sa URL). Sine-save lang kapag valid ang lahat ng iba.
    $newFile = null;
    if (!$err) {
        $upErr = '';
        $newFile = save_upload($_FILES['image_file'] ?? ['error' => UPLOAD_ERR_NO_FILE], $upErr);
        if ($upErr) $err['image_file'] = $upErr;
        elseif ($newFile) $d['image_url'] = $newFile;
    }

    if (!$err) {
        $vals = array_values($d);
        if ($id) { // UPDATE
            $pdo->prepare('UPDATE pokemon SET dex_no=?, name=?, type=?, hp=?, attack=?, defense=?, image_url=?, description=? WHERE id=?')
                ->execute([...$vals, $id]);
            if ($old !== $d['image_url']) delete_local_image($old);  // tanggalin ang lumang uploaded file
            flash($d['name'] . ' updated.');
        } else {   // CREATE
            $pdo->prepare('INSERT INTO pokemon (dex_no, name, type, hp, attack, defense, image_url, description) VALUES (?,?,?,?,?,?,?,?)')
                ->execute($vals);
            flash($d['name'] . ' added.');
        }
        header('Location: admin.php'); exit;
    }
}

function inv($k) { global $err; return isset($err[$k]) ? ' is-invalid' : ''; }
function msg($k) { global $err; return isset($err[$k]) ? '<div class="invalid-feedback">' . e($err[$k]) . '</div>' : ''; }

$title = $id ? 'Edit Pokémon' : 'Add Pokémon';
include 'header.php';
?>
<?php page_hero($title, $id ? 'I-update ang detalye ng Pokémon.' : 'Punan ang detalye ng bagong Pokémon.'); ?>
<main class="container mt-4" style="max-width:860px">
  <form method="post" enctype="multipart/form-data" class="card card-accent p-3 p-md-4" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
      <div class="col-12 col-md-4 text-center">
        <div class="poke-img rounded-3 mb-2">
          <img id="preview" src="<?= e($d['image_url'] ?: FALLBACK_IMG) ?>" data-fb="<?= e(FALLBACK_IMG) ?>" onerror="this.onerror=null;this.src=this.dataset.fb" alt="Preview">
        </div>
        <small class="text-muted">Preview ng image</small>
      </div>
      <div class="col-12 col-md-8">
        <div class="row g-3">
          <div class="col-4"><label class="form-label" for="dex_no">Dex #</label>
            <input type="number" id="dex_no" name="dex_no" class="form-control<?= inv('dex_no') ?>" value="<?= e($d['dex_no']) ?>"><?= msg('dex_no') ?></div>
          <div class="col-8"><label class="form-label" for="name">Name</label>
            <input id="name" name="name" class="form-control<?= inv('name') ?>" value="<?= e($d['name']) ?>"><?= msg('name') ?></div>
          <div class="col-12"><label class="form-label" for="type">Type</label>
            <select id="type" name="type" class="form-select<?= inv('type') ?>">
              <option value="">Choose type…</option>
              <?php foreach (TYPES as $t): ?><option <?= $d['type'] === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
            </select><?= msg('type') ?></div>
          <?php foreach (['hp' => 'HP', 'attack' => 'Attack', 'defense' => 'Defense'] as $k => $lbl): ?>
            <div class="col-4"><label class="form-label" for="<?= $k ?>"><?= $lbl ?></label>
              <input type="number" id="<?= $k ?>" name="<?= $k ?>" class="form-control<?= inv($k) ?>" value="<?= e($d[$k]) ?>"><?= msg($k) ?></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-12 col-md-6"><label class="form-label" for="image_file">Upload image</label>
        <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control<?= inv('image_file') ?>">
        <?= msg('image_file') ?><div class="form-text">JPG, PNG, WEBP, GIF · max 2 MB. Mas mataas ito kaysa sa URL.</div></div>
      <div class="col-12 col-md-6"><label class="form-label" for="image_url">o Image URL</label>
        <input id="image_url" name="image_url" class="form-control<?= inv('image_url') ?>" value="<?= e($d['image_url']) ?>" placeholder="https://…/pikachu.png"><?= msg('image_url') ?></div>
      <div class="col-12"><label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" rows="3" class="form-control<?= inv('description') ?>"><?= e($d['description']) ?></textarea><?= msg('description') ?></div>
    </div>
    <div class="d-flex gap-2 justify-content-end mt-4">
      <a href="admin.php" class="btn btn-ink">Cancel</a>
      <button class="btn btn-poke px-4"><?= $id ? 'Save changes' : 'Add Pokémon' ?></button>
    </div>
  </form>
</main>
<?php
$extraJs = "<script>
var img = document.getElementById('preview');
document.getElementById('image_url').addEventListener('input', function () {
  img.src = this.value.trim() || img.dataset.fb;
});
document.getElementById('image_file').addEventListener('change', function () {
  if (this.files[0]) img.src = URL.createObjectURL(this.files[0]);
});
</script>";
include 'footer.php';
