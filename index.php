<?php
require 'db.php';

$search = trim($_GET['search'] ?? '');
$stmt = $db->prepare('SELECT * FROM players WHERE name LIKE ? OR team LIKE ? ORDER BY points DESC');
$stmt->execute(["%$search%", "%$search%"]);
$players = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Basket</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Igrači</h1>
  <p><a href="add.php">Dodaj igrača</a></p>

  <form method="get">
    <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Ime ili tim">
    <button>Traži</button>
  </form>

  <ul>
  <?php foreach ($players as $p): ?>
    <li>
      <?= htmlspecialchars($p['name']) ?>, <?= htmlspecialchars($p['team']) ?>: <?= $p['points'] ?>
      <a href="edit.php?id=<?= $p['id'] ?>">Izmeni</a>
      <form method="post" action="delete.php" style="display:inline">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button>Obriši</button>
      </form>
    </li>
  <?php endforeach; ?>
  </ul>
</body>
</html>