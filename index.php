<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hotelName = trim($_POST["hotelName"]);
    $price = (int) $_POST["price"];
    $cityID = (int) $_POST["cityID"];

    // Validation
    if ($hotelName == "" || strlen($hotelName) > 100 || $price <= 0 || $cityID <= 0) {
        exit("Invalid hotel details");
    }
// INSERT
    $sql = "INSERT INTO exam_hotel (hotelName, price, cityID)
            VALUES (:hotelName, :price, :cityID)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':hotelName', $hotelName, PDO::PARAM_STR);
    $stmt->bindParam(':price', $price, PDO::PARAM_INT);
    $stmt->bindValue(':cityID', $cityID, PDO::PARAM_INT);

    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EXAM_HOTEL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>EXAM_HOTEL</h1>

<form method="POST" action="index.php">

    <label for="hotelName">hotel Name:</label><br>

    <input type="text" id="hotelName" name="hotelName" required maxlength="100"><br>

    <label for="price">Price:</label><br>

    <input type="number" id="price" name="price" required min="1"><br>

    <label>city_id:</label><br>

    <select name="cityID" required>
        
        <option value="">Select city</option>

        <?php foreach ($city as $city) { ?>

            <option value="<?php echo htmlspecialchars($city["hotelID"]); ?>">
                <?php echo htmlspecialchars($hotel["hotelName"]); ?>
            </option>

        <?php } ?>

    </select><br>

    <button type="submit">Add hotel</button>

</form>

<table border="1">

    <tr>
        
        <th>hotel Name</th>
        <th>Price</th>
        <th>cities</th>

    </tr>
     

</table>

</body>
</html>