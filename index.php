
<?php
require_once "connect.php";


if (isset($_POST["register"])) {

    $name = $_POST["festival_name"];
    $days = $_POST["days"];
    $course_id = $_POST["city_id"];

    $sql = "INSERT INTO students (festival_name, days, city_id)
            VALUES (:festival_name, :days, :city_id)";

    $stmt = $conn->prepare($sql);

    $stmt->bindValue(':festival_name', $name);
    $stmt->bindValue(':days', $days);
    $stmt->bindValue(':city_id', $city_id);

    $stmt->execute();

header("Location: index.php");
exit;
}

// UPDATE - Update 
if (isset($_POST["update"])) {

    $id = $_POST["id"];
    $days = $_POST["update_days"];

    $sql = "UPDATE exam_cities
            SET day = day
            WHERE city id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindValue(':days', $days);
    $stmt->bindValue(':city_id', $city_id);

    $stmt->execute();

    echo " updated successfully!";
}


// READ - 
$sql = "SELECT * FROM exam_cities";

$stmt = $conn->prepare($sql);
$stmt->execute();

$ = $stmt->fetchAll(PDO::FETCH_ASSOC);

// JOIN -
$sql = "SELECT city_id,
                festival_name,
               days,
               exam_cities.festival_name
        FROM exam_festivals
        INNER JOIN 
        ON exam_cities.course_id = city_id";

$stmt = $conn->prepare($sql);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html>
<head>
    <title>cities festival</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Festival</h1>

    <div class="card">

        <form method="POST" action="">

            <label>festival_name:</label>
            <input type="text" name="festival_name" required>

            <label>days:</label>
            <input type="number" name="days" required>

            <label>city_id:</label>
            <input type="number" name="city_id"required>

            <button type="submit" name="update">
            </button>

        </form>

    </div>

    </div>

    <!-- JOIN -->
    <div class="card">

        <h2>festival Details</h2>

        <table>

            <tr>
                <th>city_id</th>
                <th>days</th>
                <th>festivals_name</th>
            </tr>

            <?php foreach ($results as $row) { ?>

            <tr>
                <td><?php echo htmlspecialchars($row["city_id"]); ?></td>
                <td><?php echo htmlspecialchars($row["days"]);?></td>
                <td><?php echo htmlspecialchars($row["days"]);?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>

