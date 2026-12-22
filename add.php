<?php
require 'db.php';
$error = '';
$teams = $db->query('SELECT * FROM teams ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $teamId = $_POST['team_id'] ?? '';
    $points = $_POST['points'] ?? '';

    if ($name === '' || !is_numeric($teamId) || !is_numeric($points) || $points < 0 || $points > 200) {
        $error = 'Popuni sva polja ispravno.';
    } else {
        $stmt = $db->prepare('INSERT INTO players (name, team_id, points) VALUES (?, ?, ?)');
        $stmt->execute([$name, $teamId, $points]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Dodaj igrača</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Dodaj igrača</h1>
  <p><a href="index.php">Nazad na igrače</a></p>
  <p><?= $error ?></p>
  <form method="post">
    <p>Ime: <input name="name"></p>
    <p>Tim:
      <select name="team_id">
        <?php foreach ($teams as $t): ?>
          <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </p>
    <p>Poeni: <input name="points"></p>
    <button>Sačuvaj</button>
  </form>
</body>
</html>