<?php
require 'db.php';
$error = '';
$id = $_GET['id'] ?? 0;

// 1. Učitaj igrača
$stmt = $db->prepare('SELECT * FROM players WHERE id = ?');
$stmt->execute([$id]);
$player = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$player) {
    header('Location: index.php');
    exit;
}

// 2. Sačuvaj izmene
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $team = trim($_POST['team'] ?? '');
    $points = $_POST['points'] ?? '';

    if ($name === '' || $team === '' || !is_numeric($points) || $points < 0 || $points > 200) {
        $error = 'Popuni sva polja ispravno.';
    } else {
        $stmt = $db->prepare('UPDATE players SET name = ?, team = ?, points = ? WHERE id = ?');
        $stmt->execute([$name, $team, $points, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Izmeni igrača</title>
</head>
<body>
  <h1>Izmeni igrača</h1>
  <link rel="stylesheet" href="style.css">
  <p><?= $error ?></p>
  <form method="post">
    <p>Ime: <input name="name" value="<?= htmlspecialchars($player['name']) ?>"></p>
    <p>Tim: <input name="team" value="<?= htmlspecialchars($player['team']) ?>"></p>
    <p>Poeni: <input name="points" value="<?= $player['points'] ?>"></p>
    <button>Sačuvaj</button>
  </form>
</body>
</html>