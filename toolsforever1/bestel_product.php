<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = require_once "connectiedb.php";
$search = isset($_GET['search']) ? $_GET['search'] : '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Product Bestellen</title>
  <link rel="stylesheet" href="toolsforeverCSS.css">
  <script>
    function orderProduct(idproduct, naam) {
        const qty = prompt(`Hoeveel wilt u bestellen van ${naam}?`);
        if (qty && qty > 0) {
            fetch('bestelling_plaatsen.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `idproduct=${idproduct}&aantal=${qty}`
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
            })
            .catch(err => alert('Er is een fout opgetreden: ' + err));
        }
    }
  </script>
</head>
<body>
<div style="display: flex; gap: 20px; align-items: center;">
<h1><a href="overzichtscherm.php">Voorraad</a></h1>
<h3><a href="voorraad_almere.php">Almere</a></h3>
<h3><a href="voorraad_rotterdam.php">Rotterdam</a></h3>
<h3><a href="voorraad_eindhoven.php">Eindhoven</a></h3>
<h3><a href='toevoegen.php'>Product toevoegen</a></h3>
<h3><a href='delete_overzichtscherm.php'>Product verwijderen</a></h3>
<h3><a href='bestel_product.php'>Product bestellen</a></h3>
<h3><a href='bestellingslijst.php'>Bestellingen</a></h3>
<h4><a href="logout.php">Logout</a></h4>
</div>

<h2>Producten Bestellen</h2>

<!-- 🔍 Search bar -->
<form method="GET" action="">
  <input type="text" name="search" placeholder="Zoek product..." 
         value="<?php echo htmlspecialchars($search); ?>" required>
  <input type="submit" value="Zoeken">
</form>
<br>

<table>
<tr>
  <th>ID</th>
  <th>Productnaam</th>
  <th>Type</th>
  <th>Fabriek</th>
  <th>Voorraad (Aantal)</th>
  <th>Inkoopprijs</th>
  <th>Verkoopprijs</th>
  <th>Locatie</th>
  <th>Actie</th>
</tr>

<?php
if ($search) {
    $stmt = $conn->prepare("
        SELECT 
            product.idproduct, 
            product.naam, 
            product.type, 
            fabriek.naamfabriek, 
            product.aantal, 
            product.inkoopprijs, 
            product.verkoopprijs, 
            locatie.plaats
        FROM voorraad
        INNER JOIN product ON voorraad.idvoorraad = product.idvoorraad
        INNER JOIN fabriek ON product.idfabriek = fabriek.idfabriek
        INNER JOIN locatie ON voorraad.idvoorraad = locatie.idvoorraad
        WHERE product.naam LIKE ?
    ");
    $searchTerm = '%' . $search . '%';
    $stmt->bind_param("s", $searchTerm);
} else {
    $stmt = $conn->prepare("
        SELECT 
            product.idproduct, 
            product.naam, 
            product.type, 
            fabriek.naamfabriek, 
            product.aantal, 
            product.inkoopprijs, 
            product.verkoopprijs, 
            locatie.plaats
        FROM voorraad
        INNER JOIN product ON voorraad.idvoorraad = product.idvoorraad
        INNER JOIN fabriek ON product.idfabriek = fabriek.idfabriek
        INNER JOIN locatie ON voorraad.idvoorraad = locatie.idvoorraad
    ");
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<tr><td colspan='9'>Geen producten gevonden.</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idproduct']}</td>
                <td>{$row['naam']}</td>
                <td>{$row['type']}</td>
                <td>{$row['naamfabriek']}</td>
                <td>{$row['aantal']}</td>
                <td>{$row['inkoopprijs']}</td>
                <td>{$row['verkoopprijs']}</td>
                <td>{$row['plaats']}</td>
                <td><button onclick=\"orderProduct({$row['idproduct']}, '{$row['naam']}')\">Bestel</button></td>
              </tr>";
    }
}

$stmt->close();
?>
</table>
</body>
</html>
