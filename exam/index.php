<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>
		
	</title>
</head>
<body>
<header><h1>EXAM</h1></header>

<?php
require 'connect.php';
	try {
  $sql = "SELECT exam_hotels.city_id, exam_hotels.hotel_name,exam_hotels.price FROM exam_hotels 
  LEFT JOIN exam_cities ON 
  exam_hotels.city_id=exam_cities.city_id ";
  $result = $pdo->query($sql);
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>city_id</th><th>hotel_name</th><th>price</th></tr>";
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['city_id'] . "</td>";
      echo "<td>" . $row['hotel_name'] . "</td>";
      echo "<td>" . $row['price'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

?>

<main>
		<a href="add.php">ADD</a>
	</p>
</main>
</body>
</html>