<?php
require 'config.php';
$title = 'Pokémon List';

// READ (with search + type filter)
$q = trim($_GET['q'] ?? '');
$type = $_GET['type'] ?? '';
$where = ' WHERE 1';
$params = [];
if ($q !== '') { $where .= ' AND (name LIKE ? OR dex_no = ?)'; $params[] = "%$q%"; $params[] = (int)$q; }
if (in_array($type, TYPES, true)) { $where .= ' AND type = ?'; $params[] = $type; }

$per = 24;                                   // cards bawat page
$cnt = $pdo->prepare('SELECT COUNT(*) FROM pokemon' . $where);
$cnt->execute($params);
$total = (int)$cnt->fetchColumn();
$page = min(max(1, (int)($_GET['page'] ?? 1)), max(1, (int)ceil($total / $per)));
$stmt = $pdo->prepare('SELECT * FROM pokemon' . $where . ' ORDER BY dex_no, name LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per));
$stmt->execute($params);
$list = $stmt->fetchAll();

include 'header.php';
?>
<section class="hero">
  <div class="container position-relative">
    <h1 class="display-5 fw-semibold mb-1">Hanapin ang Pokémon mo</h1>
    <p class="mb-4 opacity-75"><?= number_format($total) ?> Pokémon sa listahan</p>
    <form class="row g-2" method="get">
      <div class="col-12 col-md-5"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Name o Dex number" aria-label="Search"></div>
      <div class="col-7 col-md-3">
        <select class="form-select" name="type" aria-label="Type">
          <option value="">All types</option>
          <?php foreach (TYPES as $t): ?><option <?= $type === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-5 col-md-4 d-flex gap-2">
        <button class="btn btn-yellow flex-fill">Search</button>
        <a href="index.php" class="btn btn-outline-light">Reset</a>
      </div>
    </form>
  </div>
</section>
<?php show_flash(); ?>

<main class="container mt-4">
<?php if (!$list): ?>
  <div class="text-center py-5">
    <img src="<?= e(FALLBACK_IMG) ?>" class="img-fluid mb-3" style="max-width:120px" alt="">
    <p class="fs-5">Walang nahanap na Pokémon.</p>
    <?php if (is_admin()): ?><a href="form.php" class="btn btn-poke">Add a Pokémon</a><?php endif; ?>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
  <?php foreach ($list as $p): $tc = 't-' . strtolower($p['type']); ?>
    <div class="col">
      <article class="card poke-card h-100 <?= $tc ?>">
        <div class="poke-img">
          <img src="<?= e($p['image_url'] ?: FALLBACK_IMG) ?>" data-fb="<?= e(FALLBACK_IMG) ?>" onerror="this.onerror=null;this.src=this.dataset.fb" alt="<?= e($p['name']) ?>" loading="lazy">
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h2 class="h5 mb-0"><?= e($p['name']) ?></h2>
            <span class="text-muted small">#<?= str_pad($p['dex_no'], 3, '0', STR_PAD_LEFT) ?></span>
          </div>
          <span class="badge type-badge mb-3"><?= e($p['type']) ?></span>
          <?php foreach (['hp' => 'HP', 'attack' => 'ATK', 'defense' => 'DEF'] as $k => $lbl): ?>
            <div class="d-flex align-items-center gap-2 small mb-1">
              <span class="stat-lbl"><?= $lbl ?></span>
              <div class="progress flex-grow-1" role="progressbar" aria-valuenow="<?= (int)$p[$k] ?>" aria-valuemin="0" aria-valuemax="200">
                <div class="progress-bar" style="width:<?= min(100, round($p[$k] / 200 * 100)) ?>%"></div>
              </div>
              <span class="stat-val"><?= (int)$p[$k] ?></span>
            </div>
          <?php endforeach; ?>
          <?php if ($p['description']): ?><p class="small text-muted mt-3 mb-0"><?= e($p['description']) ?></p><?php endif; ?>
        </div>
        <?php if (is_admin()): ?>
        <div class="card-footer bg-white border-0 pt-0 pb-3 d-flex gap-2">
          <a href="form.php?id=<?= (int)$p['id'] ?>" class="btn btn-ink btn-sm flex-fill">Edit</a>
          <button type="button" class="btn btn-poke btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#delModal"
                  data-id="<?= (int)$p['id'] ?>" data-name="<?= e($p['name']) ?>">Delete</button>
        </div>
        <?php endif; ?>
      </article>
    </div>
  <?php endforeach; ?>
  </div>
  <div class="mt-4"><?php pager($total, $per, $page); ?></div>
<?php endif; ?>
</main>

<?php
if (is_admin()) { $back = 'index.php'; include 'delete_modal.php'; }
include 'footer.php';
