<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gabi Cuisine - Paste Bolognese</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/RRstyle.css">
    <script type="text/javascript" src="JS/calculator_portii.js"></script>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main>
        <form>
            <input type="button" style="opacity: 0%;">
        </form>

        <div class="container">
            <div class="image-container">
                <img src="SVG/Paste.webp" alt="Paste Bolognese">
            </div>

            <div class="text" style="margin-left: 1rem;">
                <p>Pastele Bolognese, cunoscute și sub numele de <em>Spaghetti alla Bolognese</em>, sunt un preparat italienesc savurat în întreaga lume. Mâncarea include spaghetti serviți cu un sos de roșii și carne, aromat cu legume și ierburi. Originile pot fi urmărite în orașul Bologna din regiunea Emilia-Romagna din Italia. Este un fel de mâncare consistent, aromat și perfect pentru o masă de familie sau o cină cu prietenii.</p>
                
                <label for="servings">Număr porții:</label>
                <input type="number" id="servings" value="1" min="1" onchange="updateQuantities()" />

                <table>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="200" data-unit="g">200g</span></td><td>Spaghetti</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="300" data-unit="g">300g</span></td><td>Carne tocată de vită</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="1" data-unit="buc">1</span></td><td>Ceapă medie</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="1" data-unit="buc">1</span></td><td>Morcov</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="2" data-unit="catei">2</span></td><td>Căței de usturoi</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="400" data-unit="g">400g</span></td><td>Roșii pasate</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="2" data-unit="linguri">2</span></td><td>Ulei de măsline</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="50" data-unit="ml">50ml</span></td><td>Vin roșu</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="1" data-unit="lingurita">1</span></td><td>Busuioc uscat</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="1" data-unit="lingurita">1</span></td><td>Oregano</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="50" data-unit="g">50g</span></td><td>Parmezan ras</td></tr>
                    <tr><td><input type="checkbox"><span class="item" data-quantity="1" data-unit="varf">1</span></td><td>Sare și piper după gust</td></tr>
                </table>

                <h4>Etapa 1</h4>
                <p>Toacă mărunt ceapa, morcovul și usturoiul. Într-o tigaie mare, încinge uleiul de măsline și călește legumele la foc mic până devin moi și ușor aurii.</p>

                <h4>Etapa 2</h4>
                <p>Adaugă carnea tocată și gătește până își schimbă complet culoarea. Toarnă vinul roșu și lasă-l să se evapore câteva minute. Apoi adaugă roșiile pasate, busuiocul, oregano, sarea și piperul. Fierbe la foc mic 20–25 de minute, amestecând din când în când.</p>

                <h4>Etapa 3</h4>
                <p>Între timp, fierbe pastele conform instrucțiunilor de pe ambalaj, în apă cu sare. Când sunt gata, scurge-le și păstrează puțină apă de fierbere pentru sos.</p>

                <h4>Etapa 4</h4>
                <p>Amestecă pastele cu sosul Bolognese, adăugând puțină apă de la paste dacă sosul e prea dens. Servește imediat, presărând parmezan ras deasupra.</p>
            </div>
        </div>
    </main>
</body>
</html>
