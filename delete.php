<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare('DELETE FROM players WHERE id = ?');
    $stmt->execute([$_POST['id'] ?? 0]);
}
header('Location: index.php');
exit;