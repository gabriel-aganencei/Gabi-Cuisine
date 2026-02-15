<?php
include 'navbar.php';

$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "retete_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");
if ($conn->connect_error) die("Conexiune eșuată: " . $conn->connect_error);

$sql = "SELECT id, titlu, imagine, descriere FROM retete";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gabi Cuisine - Rețete</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/Rstyle.css">
</head>
<body>
<main>
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $titlu = $row['titlu'];
        $imagine = $row['imagine'];
        $descriere = $row['descriere'];
        ?>
        <a class="card-link" href="reteta.php?id=<?php echo $id; ?>">
            <div class="d1">
                <div class="d2">
                    <img class="d2-img" src="<?php echo $imagine; ?>" alt="<?php echo $titlu; ?>"/>
                </div>
                <div class="d3">
                    <div class="d4"><h2><?php echo $titlu; ?></h2></div>
                    <div class="d5">
                        <h3 class="d5-txt">
                            <?php echo (strlen($descriere) > 200) ? substr($descriere,0,200).'...' : $descriere; ?>
                        </h3>
                    </div>
                    <div class="d6"><div class="d7"></div></div>
                </div>
            </div>
        </a>
        <br>
        <?php
    }
} else {
    echo "<p>Nu există rețete în baza de date.</p>";
}
$conn->close();
?>
</main>
</body>
</html>
