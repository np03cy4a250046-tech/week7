<?php
require "connect.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name =$_POST['player_name'];
        $age = $_POST['age'];
        $city_id = $_POST['city_id'];
        $stmt = $pdo->prepare("INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $age, $city_id]);
        header('location: index.php');

    };
  $players = $pdo->query("SELECT * FROM exam_players s INNER JOIN exam_cities c ON s.city_id = c.city_id")->fetchAll();
$cities = $pdo->query("SELECT * FROM exam_cities")->fetchAll();
?>
<!DOCTYPE html>
<html>
<body>



<h1>Players</h1>
<form method="POST" method="action">
  <label for="player_name">player_name:</label><br>
  <input type="text" id="player_name" name="player_name"><br>
  <label for="age">age:</label><br>
  <input type="number" id="age" name="age"><br>
  <label for="city_id">city_id:</label> <br>
  <input type="number" id="city_id" name="city_id"><br>
  <button type="submit">submit</button>
</form>
<table>
  <tr><th>player_name</th><th>age</th><th>city_name</th>
  <?php foreach ($cities as $s): ?>

  <tr>
    <td><?= htmlspecialchars($s['player_name']) ?></td>
    <td><?= htmlspecialchars($s['age']) ?></td>
    <td><?= htmlspecialchars($s['city_name']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>