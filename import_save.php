<?php
// Tumatanggap ng batch ng Pokémon (JSON) galing sa import_pokemon.php
require 'config.php';
require_admin();
header('Content-Type: application/json; charset=utf-8');

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in) || !hash_equals($_SESSION['csrf'] ?? '', (string)($in['csrf'] ?? ''))) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid token. I-refresh ang page.']);
    exit;
}

$overwrite = !empty($in['overwrite']);
$added = $updated = $skipped = 0;
$clamp = fn($v) => max(1, min(255, (int)$v));

$find = $pdo->prepare('SELECT id, image_url FROM pokemon WHERE dex_no = ? ORDER BY id LIMIT 1');
$ins  = $pdo->prepare('INSERT INTO pokemon (dex_no, name, type, hp, attack, defense, image_url, description) VALUES (?,?,?,?,?,?,?,?)');
$upd  = $pdo->prepare('UPDATE pokemon SET name=?, type=?, hp=?, attack=?, defense=?, image_url=?, description=? WHERE id=?');

$pdo->beginTransaction();
foreach (array_slice($in['rows'] ?? [], 0, 100) as $r) {
    $dex  = (int)($r['dex_no'] ?? 0);
    $name = mb_substr(trim((string)($r['name'] ?? '')), 0, 50);
    $type = (string)($r['type'] ?? '');
    $img  = (string)($r['image_url'] ?? '');
    if ($dex < 1 || $dex > 5000 || $name === '' || !in_array($type, TYPES, true)) { $skipped++; continue; }
    if (!preg_match('#^https://#i', $img) || strlen($img) > 255) $img = '';
    $desc = mb_substr(trim((string)($r['description'] ?? '')), 0, 500);

    $find->execute([$dex]);
    $row = $find->fetch();
    if (!$row) {
        $ins->execute([$dex, $name, $type, $clamp($r['hp'] ?? 1), $clamp($r['attack'] ?? 1), $clamp($r['defense'] ?? 1), $img, $desc]);
        $added++;
    } elseif ($overwrite) {
        if (preg_match(LOCAL_IMG_RE, (string)$row['image_url'])) $img = $row['image_url'];  // huwag burahin ang na-upload na image
        $upd->execute([$name, $type, $clamp($r['hp'] ?? 1), $clamp($r['attack'] ?? 1), $clamp($r['defense'] ?? 1), $img, $desc, $row['id']]);
        $updated++;
    } else {
        $skipped++;
    }
}
$pdo->commit();
echo json_encode(['added' => $added, 'updated' => $updated, 'skipped' => $skipped]);
