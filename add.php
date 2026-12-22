<?php
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $team = trim($_POST['team'] ?? '');
    $points = $_POST['points'] ?? '';

    if ($name === '' || $team === '' || !is_numeric($points) || $points < 0 || $points > 200) {
        $error = 'Popuni sva polja ispravno.';
    } else {
        $stmt = $db->prepare('INSERT INTO players (name, team, points) VALUES (?, ?, ?)');
        $stmt->execute([$name, $team, $points]);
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
  <p><?= $error ?></p>
  <form method="post">
    <p>Ime: <input name="name"></p>
    <p>Tim: <input name="team"></p>
    <p>Poeni: <input name="points"></p>
    <button>Sačuvaj</button>
  </form>
</body>
</html>