<?php
// Wraps the remaining unsalted SHA-1 passwords, for players who may never log in again.
// Safe to rerun, and players can log in while it runs.
require __DIR__ . '/../php/admin/config.php';

$rows = $db->query("SELECT id, mdp FROM joueur WHERE mdp ~ '^[0-9a-f]{40}$'")->fetchAll();
$update = $db->prepare('UPDATE joueur SET mdp = ? WHERE id = ? AND mdp = ?');
foreach ($rows as $row) {
    $update->execute([password_hash($row['mdp'], PASSWORD_DEFAULT), $row['id'], $row['mdp']]);
}
echo count($rows), " passwords rehashed\n";
