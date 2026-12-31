<?
require "connect.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotelid = $_POST['hotel_id'];
    $hotelname = $_POST['hotel_name'];
    $price = $_POST['price'];
    $cityid= $_POST['city_id'];

    $stmt=$pdo -> prepare("INSERT INTO exam_hotels (hotel_id,hotel_name,price,city_id) VALUES (?, ?, ?,?)");
    $stmt-> execute([$hotelid,$hotelname,$price,$cityid]);

   header("location:index.php");
   exit();
  }
$stmt=$pdo -> query("SELECT* FROM exam_hotels");
$hotels=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="style.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>exam</title>
</head>
<body>
 <form action="" method="POST">
 	 <h1>Hotels</h1>
      <label for="hotel_name">hotel name:</label><br>
      <input type="text" id="hotel_name" name="hotel_name" required><br>
      <label for="price">Price:</label><br>
     <input type="number" id="price" name="price" required><br>
      <label for="city_id">City id:</label><br>
     <input type="number" id="city_id" name="city_id" required>
      <input type="submit" value="Add">
 </form>
<div class="container">
	<?php foreach ($hotels as $hotel): ?>
	 <div class = "card">
	 	<tr>
	 	<th>Hotel Name:
	 	
	 	</th>
	 	<th>Price:
	 		<?=htmlspecialchars($hotel['price']) ?>
	 	</th>
	 	<th>City name:
	 		
	 	</th>
	 </tr>
	 	<a href="add.php?id?=<?$hotel['hotel_id']?>"> add </a>
	 </div>	
	<?php endforeach?>

</div>
</body> 	
</html>
   

            