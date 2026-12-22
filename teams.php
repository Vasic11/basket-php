<?php
require 'db.php';
$error = '';
$teams = $db->query('SELECT * FROM teams ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');


    if ($name === '') {
        $error = 'Popuni sva polja ispravno.';
    } else {
        try {
            $stmt = $db->prepare('INSERT INTO teams (name) VALUES (?)');
            $stmt->execute([$name]);
            header('Location: teams.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Tim nije sačuvan. Možda već postoji.';
        }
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
  <a href="index.php">Nazad na igrače</a>
  <p><?= $error ?></p>

  <form method="post">
    <p>Ime: <input name="name"></p>
    <button>Sačuvaj</button>
  </form>
    <ul>
        <?php foreach ($teams as $t): ?>
        <li><?= htmlspecialchars($t['name']) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>