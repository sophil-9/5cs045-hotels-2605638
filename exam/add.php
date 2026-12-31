<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
	$hotel_name = trim($_POST['hotel_name']??'');
	$price = trim($_POST['price']??'');
	$city_id = trim($_POST['city_id']??'');	
	$error='';

	if ($hotel_name==='') {
		$error='Name Error';
	}
	if ($price===''||(int)$price<1) {
		$error='price Error';
	}
	if ($city_id===''||(int)$city_id<1) {
		$error='city_id Error';
	}
	 if ($error==='') {
	 	try {
		  $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?,?,?)";
		  $stmt = $pdo->prepare($sql);
		  $stmt->execute([$hotel_name,$price,$city_id]);
		  echo "New record created successfully";
		} catch(PDOException $e) {
		  echo $sql . "<br>" . $e->getMessage();
		}
	 }
	
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title></title>
</head>
<body>

	<form method="post">
  <label for="hotel_name">hotel_name</label><br>
  <input type="text" id="hotel_name" name="hotel_name" required><br>
  <label for="price">price</label><br>
  <input type="number" id="price" name="price" required><br>
  <label for="city_id">city_id</label><br>
  <input type="number" id="city_id" name="city_id" required><br>
  <button type="Submit">Submit</button>
</form>
<p>
  back to home?
  <a href="index.php">click here</a>
</p>
</body>
</html>