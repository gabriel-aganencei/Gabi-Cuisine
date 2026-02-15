<?php
include 'navbar.php';

$servername = "localhost";
$username = "root";
$password = "root"; // înlocuiește cu parola ta
$dbname = "retete_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");
mysqli_set_charset($conn, "utf8mb4");

if ($conn->connect_error) die("Conexiune eșuată: " . $conn->connect_error);

// Preluare rețeta săptămânii
$sql = "SELECT id, titlu, descriere, imagine FROM retete WHERE titlu = 'Lasagna Bechamel' LIMIT 1";
$result = $conn->query($sql);
$rețetaID = 1; // default
$rețetaImg = "";
$rețetaTitlu = "Lasagna Bechamel";
$rețetaDescriere = "";
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $rețetaID = $row['id'];
    $rețetaImg = $row['imagine'];
    $rețetaTitlu = $row['titlu'];
    $rețetaDescriere = $row['descriere'];
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Gabi Cuisine</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>
<main>
    <div class="home_img">
        <img class="kitchen_img" src="SVG/kitchen.jpg">
        <div class="home_txt">
            <h1>What's cooking? Good looking.</h1>
        </div>
    </div>

      <div class="about-container">
            <div class="about-content">
               <p>Salut! Sunt Gabi, student la Facultatea de Automatică și Calculatoare, pasionat de gătit. Pasiunea mea a început în cămin, unde imi petreceam cu colegii serile gătind rețete simple și experimentând cu ingrediente. De atunci, am decis să împărtășesc această dragoste pentru gătit cu voi pe acest site.</p>

<p>Scopul meu este să ofer inspirație și suport oricărui iubitor de gătit, indiferent de nivelul de experiență. Fie că ești începător sau un bucătar experimentat, aici vei găsi:</p>
<ul>
    <li>Rețete variate, de la preparate tradiționale la inovații culinare.</li>
    <li>Trucuri și sfaturi pentru a economisi timp și a obține gusturi perfecte.</li>
    <li>Un loc unde pot împărtăși rețetele și experiențele mele culinare.</li>
</ul>

<p>Nu sunt doar un student care iubește să gătească – vreau să creez un spațiu în care pasiunile mele să inspire pe oricine să încerce noi rețete și să experimenteze în bucătărie. Rețetele mele sunt testate, ușor de urmat și explicate pas cu pas.</p>

<p>Alătură-te călătoriei mele culinare și descoperă plăcerea de a găti!</p>

            </div>
        </div>

        <div class="blog-container">
            <div class="blog-header">
                <h2>Descoperă trucuri și sfaturi esențiale pentru bucătăria ta.</h2>
            </div>
        
            <div class="blog-articles">
                <div class="blog-card">
                    <img src="SVG/cutboard.jpg">
                    <h3>Tehnici de tăiere a legumelor ca un chef</h3>
                    <p>Află cum să folosești corect cuțitul pentru a tăia rapid și eficient.</p>
                    <a href="https://www.youtube.com/watch?v=YrHpeEwk_-U" target="blank" class="btn">Vezi Video</a> <!-- de schimbat aici pt narcis -->
                </div>
        
                <div class="blog-card">
                    <img src="SVG/tools.webp">
                    <h3>Top 10 echipamente esențiale în bucătărie</h3>
                    <p>Descoperă ustensilele care îți vor face viața mai ușoară în bucătărie.</p>
                    <a href="https://www.youtube.com/watch?v=WjWaaiMiGxI" target="blank" class="btn">Vezi Video</a> <!-- de schimbat aici pt narcis -->
                </div>
        
                <div class="blog-card">
                    <img src="SVG/Spices.jpg" >
                    <h3>Secretele condimentelor: cum să le folosești corect</h3>
                    <p>Învață să combini aromele pentru rețete delicioase.</p>
                    <a href="https://www.youtube.com/watch?v=bsYzWK3cxOM" target="blank" class="btn">Vezi Video</a> <!-- de schimbat aici pt narcis -->
                </div>
            </div>
        </div>

    <div class="about-container">
        <div class="about-content">
            <h1>Rețeta Săptămânii: <?php echo $rețetaTitlu; ?></h1>
            <img src="<?php echo $rețetaImg; ?>" alt="<?php echo $rețetaTitlu; ?>" style="max-width:100%; height:auto;">
            <p><?php echo $rețetaDescriere; ?></p>
            <a href="reteta.php?id=<?php echo $rețetaID; ?>" class="btn">Vezi Reteta COMPLETA</a>
        </div>
    </div>
</main>
</body>
</html>
