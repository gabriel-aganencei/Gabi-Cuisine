<?php
include 'navbar.php';

$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "retete_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");
if ($conn->connect_error) die("Conexiune eșuată: " . $conn->connect_error);

$id = intval($_GET['id']);
$sql = "SELECT * FROM retete WHERE id = $id";
$result = $conn->query($sql);
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $titlu = $row['titlu'];
    $imagine = $row['imagine'];
    $descriere = $row['descriere'];
    $ingrediente = $row['ingrediente'];
    $pasi = $row['pasi'];
} else {
    echo "Rețeta nu există.";
    exit;
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $titlu; ?> - Gabi Cuisine</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/RRstyle.css">
    <script src="JS/calculator_portii.js"></script>
</head>
<body>
<main>
   <div class="container">
        <div class="image-container">
            <img src="<?php echo $imagine; ?>" alt="<?php echo $titlu; ?>">    
        </div>
        <div class="text" style="margin-left: 1rem;">
            <p><?php echo $descriere; ?></p>

            <label for="servings">Număr porții:</label>
            <input type="number" id="servings" value="1" min="1" onchange="updateQuantities()" />

        <table>
<?php
$ingrediente_array = explode(',', $ingrediente);
foreach($ingrediente_array as $item){

    // Extragem numărul de la început (cantitatea)
    preg_match('/([0-9]+\.?[0-9]*)\s*([a-zA-Zăîâșț]+)?\s*(.*)/u', trim($item), $match);

    $cantitate = isset($match[1]) ? $match[1] : 0;         // ex: 150
    $unit = isset($match[2]) ? $match[2] : "";             // ex: g, ml (dacă există)
    $nume = isset($match[3]) ? trim($match[3]) : $item;    // restul textului

    echo "
    <tr>
        <td><input type='checkbox'></td>
        <td>
            <span class='item' data-quantity='$cantitate' data-unit='$unit'>
                $cantitate$unit
            </span> 
            $nume
        </td>
    </tr>";
}
?>
</table>


            <?php
            $pasi_array = explode('.', $pasi);
            $etapa = 1;
            foreach($pasi_array as $pas){
                $pas = trim($pas);
                if($pas != ""){
                    echo "<h4>Etapa $etapa</h4>";
                    echo "<p>$pas.</p>";
                    $etapa++;
                }
            }
            ?>
        </div>
   </div>
</main>
</body>
</html>
