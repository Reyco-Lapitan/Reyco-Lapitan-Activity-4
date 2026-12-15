<?php
require 'config.php';
require_admin();
$title = 'Admin';
$q = trim($_GET['q'] ?? '');
$where = ''; $params = [];
if ($q !== '') { $where = ' WHERE name LIKE ? OR dex_no = ?'; $params = ["%$q%", (int)$q]; }
$per = 25;
$cnt = $pdo->prepare('SELECT COUNT(*) FROM pokemon' . $where);
$cnt->execute($params);
$total = (int)$cnt->fetchColumn();
$page = min(max(1, (int)($_GET['page'] ?? 1)), max(1, (int)ceil($total / $per)));
$stmt = $pdo->prepare('SELECT * FROM pokemon' . $where . ' ORDER BY dex_no, id LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per));
$stmt->execute($params);
$list = $stmt->fetchAll();
include 'header.php';
?>
<?php page_hero('Manage Pokémon', number_format($total) . ' total · naka-login bilang ' . $_SESSION['user']['username']); ?>
<main class="container mt-4">
  <?php if (default_pw_in_use($pdo, $_SESSION['user']['username'])): ?>
    <div class="alert alert-warning">Default pa rin ang password mo. <a href="change_password.php">Palitan na ngayon</a>.</div>
  <?php endif; ?>
  <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2 flex-grow-1" style="max-width:420px">
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Hanapin: name o Dex #" aria-label="Search">
      <button class="btn btn-ink">Search</button>
    </form>
    <div class="d-flex flex-wrap gap-2">
      <a href="import_pokemon.php" class="btn btn-ink">Import 1000+</a>
      <a href="export_sql.php" class="btn btn-ink">Download SQL</a>
      <a href="form.php" class="btn btn-poke">+ Add Pokémon</a>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr>
          <th>Image</th><th class="d-none d-md-table-cell">Dex #</th><th>Name</th><th class="d-none d-sm-table-cell">Type</th><th class="text-end d-none d-md-table-cell">HP</th><th class="text-end d-none d-md-table-cell">ATK</th><th class="text-end d-none d-md-table-cell">DEF</th><th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($list as $p): ?>
          <tr>
            <td><img class="thumb t-<?= strtolower(e($p['type'])) ?>" src="<?= e($p['image_url'] ?: FALLBACK_IMG) ?>" data-fb="<?= e(FALLBACK_IMG) ?>" onerror="this.onerror=null;this.src=this.dataset.fb" alt="<?= e($p['name']) ?>" loading="lazy"></td>
            <td class="d-none d-md-table-cell">#<?= str_pad($p['dex_no'], 3, '0', STR_PAD_LEFT) ?></td>
            <td class="fw-medium"><?= e($p['name']) ?><br><span class="badge type-badge d-sm-none t-<?= strtolower(e($p['type'])) ?>"><?= e($p['type']) ?></span></td>
            <td class="d-none d-sm-table-cell"><span class="badge type-badge t-<?= strtolower(e($p['type'])) ?>"><?= e($p['type']) ?></span></td>
            <td class="text-end d-none d-md-table-cell"><?= (int)$p['hp'] ?></td>
            <td class="text-end d-none d-md-table-cell"><?= (int)$p['attack'] ?></td>
            <td class="text-end d-none d-md-table-cell"><?= (int)$p['defense'] ?></td>
            <td class="text-end text-nowrap">
              <a href="form.php?id=<?= (int)$p['id'] ?>" class="btn btn-ink btn-sm">Edit</a>
              <button type="button" class="btn btn-poke btn-sm" data-bs-toggle="modal" data-bs-target="#delModal"
                      data-id="<?= (int)$p['id'] ?>" data-name="<?= e($p['name']) ?>">Delete</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$list): ?><tr><td colspan="8" class="text-center py-4 text-muted">Walang nahanap. Mag-add o i-click ang “Import 1000+”.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-4"><?php pager($total, $per, $page); ?></div>
</main>
<?php $back = 'admin.php'; include 'delete_modal.php'; include 'footer.php';
