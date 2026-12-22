<?php
require 'db.php';
$error = '';
$teams = $db->query('SELECT * FROM teams ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '' ) {
        $error = 'Popuni sva polja ispravno.';
    } else {
        $stmt = $db->prepare('INSERT INTO teams (name) VALUES (?)');
        $stmt->execute([$name]);
        header('Location: teams.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Timovi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Timovi</h1>
  <p><a href="index.php">Nazad na igrače</a></p>
  <p><?= $error ?></p>

  <form method="post">
    <p>Ime: <input name="name"></p>
    <button>Sačuvaj</button>
</form>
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