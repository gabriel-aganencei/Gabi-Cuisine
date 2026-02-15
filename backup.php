<?php
$servername = "localhost";
$username = "root";
$password = "root"; // parola ta
$dbname = "retete_db";

// Conexiune MySQL
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Conexiune eșuată: " . $conn->connect_error);

// Forțează charset utf8mb4
$conn->set_charset("utf8mb4");
mysqli_query($conn, "SET NAMES 'utf8mb4'");

// Selectăm toate textele din tabelul retete
$sql = "SELECT id, titlu, descriere FROM retete";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $id = $row['id'];

        // Convertește textul în UTF-8
        $titlu_utf8 = mb_convert_encoding($row['titlu'], "UTF-8", "Windows-1252");
        $descriere_utf8 = mb_convert_encoding($row['descriere'], "UTF-8", "Windows-1252");

        // Actualizăm tabelul cu textele corectate
        $update_sql = "UPDATE retete SET titlu=?, descriere=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssi", $titlu_utf8, $descriere_utf8, $id);
        $stmt->execute();
    }
    echo "Textul a fost convertit și rescris în UTF-8!";
} else {
    echo "Nu există înregistrări în tabel.";
}

$conn->close();
?>
