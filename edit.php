<?php
require 'db.php';
$error = '';
$teams = $db->query('SELECT * FROM teams ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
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
    $teamId = $_POST['team_id'] ?? '';
    $points = $_POST['points'] ?? '';

    if ($name === '' || !is_numeric($teamId) || !is_numeric($points) || $points < 0 || $points > 200) {
        $error = 'Popuni sva polja ispravno.';
    } else {
        $stmt = $db->prepare('UPDATE players SET name = ?, team_id = ?, points = ? WHERE id = ?');
        $stmt->execute([$name, $teamId, $points, $id]);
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
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Izmeni igrača</h1>
  <p><?= $error ?></p>
  <form method="post">
    <p>Ime: <input name="name" value="<?= htmlspecialchars($player['name']) ?>"></p>
    <p>Tim:
    <select name="team_id">
        <?php foreach ($teams as $t): ?>
        <option value="<?= $t['id'] ?>" <?= $t['id'] == $player['team_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($t['name']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    </p>
    <p>Poeni: <input name="points" value="<?= $player['points'] ?>"></p>
    <button>Sačuvaj</button>
  </form>
</body>
</html>