<?php
// I-download ang buong pokemon table bilang .sql (para sa kagrupo / GitHub / backup)
require 'config.php';
require_admin();

header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="pokemon_full.sql"');

echo "-- Pokédex export · " . date('Y-m-d H:i') . "\n";
echo "-- I-import sa phpMyAdmin. Buburahin at gagawing muli ang 'pokemon' table.\n";
echo "-- (Ang admin account ay awtomatikong nagagawa ng config.php.)\n\n";
echo "CREATE DATABASE IF NOT EXISTS pokemon_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\nUSE pokemon_db;\n\n";
echo "DROP TABLE IF EXISTS pokemon;\n";
echo "CREATE TABLE pokemon (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dex_no INT NOT NULL,
  name VARCHAR(50) NOT NULL,
  type VARCHAR(20) NOT NULL,
  hp TINYINT UNSIGNED NOT NULL DEFAULT 50,
  attack TINYINT UNSIGNED NOT NULL DEFAULT 50,
  defense TINYINT UNSIGNED NOT NULL DEFAULT 50,
  image_url VARCHAR(255) DEFAULT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);\n\n";

$rows = $pdo->query('SELECT dex_no, name, type, hp, attack, defense, image_url, description FROM pokemon ORDER BY dex_no, id');
$buf = [];
$flush = function () use (&$buf) {
    if (!$buf) return;
    echo "INSERT INTO pokemon (dex_no, name, type, hp, attack, defense, image_url, description) VALUES\n" . implode(",\n", $buf) . ";\n";
    $buf = [];
};
foreach ($rows as $r) {
    // Ang na-upload na files ay wala sa ibang computer, kaya blank ang image nila dito
    $img = preg_match(LOCAL_IMG_RE, (string)$r['image_url']) ? '' : (string)$r['image_url'];
    $buf[] = '(' . (int)$r['dex_no'] . ',' . $pdo->quote($r['name']) . ',' . $pdo->quote($r['type']) . ','
           . (int)$r['hp'] . ',' . (int)$r['attack'] . ',' . (int)$r['defense'] . ',' . $pdo->quote($img) . ',' . $pdo->quote((string)$r['description']) . ')';
    if (count($buf) >= 100) $flush();
}
$flush();
