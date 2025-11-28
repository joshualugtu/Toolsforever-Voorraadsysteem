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
  <title>Bestellingen</title>
  <link rel="stylesheet" href="toolsforeverCSS.css">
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

<h2>Bestellingenlijst</h2>


<?php
if (isset($_GET['success'])) {
    echo "<p style='color: purple;'> Bestelling succesvol bevestigd en voorraad bijgewerkt!</p>";
}
?>


<form method="GET" action="">
  <input type="text" name="search" placeholder="Zoek bestelling op productnaam..." 
         value="<?php echo htmlspecialchars($search); ?>" required>
  <input type="submit" value="Zoeken">
</form>
<br>

<table>
<tr>
  <th>ID bestelling</th>
  <th>ID product</th>
  <th>Productnaam</th>
  <th>Type</th>
  <th>Fabriek</th>
  <th>Aantal besteld</th>
  <th>Inkoopprijs</th>
  <th>Verkoopprijs</th>
  <th>Locatie</th>
  <th>Datum besteld</th>
  <th>Actie</th>
</tr>

<?php
if ($search) {
    $stmt = $conn->prepare("
        SELECT 
            b.idbestellijst, 
            p.idproduct,
            p.naam, 
            p.type, 
            f.naamfabriek, 
            b.aantal AS besteld_aantal, 
            p.inkoopprijs, 
            p.verkoopprijs, 
            l.plaats AS locatie, 
            b.DatumBesteld
        FROM bestellijst b
        INNER JOIN product p ON b.idproduct = p.idproduct
        INNER JOIN fabriek f ON p.idfabriek = f.idfabriek
        INNER JOIN voorraad v ON p.idvoorraad = v.idvoorraad
        INNER JOIN locatie l ON v.idvoorraad = l.idvoorraad
        WHERE p.naam LIKE ?
        ORDER BY b.DatumBesteld DESC
    ");
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $stmt = $conn->prepare("
        SELECT 
            b.idbestellijst, 
            p.idproduct,
            p.naam, 
            p.type, 
            f.naamfabriek, 
            b.aantal AS besteld_aantal, 
            p.inkoopprijs, 
            p.verkoopprijs, 
            l.plaats AS locatie, 
            b.DatumBesteld
        FROM bestellijst b
        INNER JOIN product p ON b.idproduct = p.idproduct
        INNER JOIN fabriek f ON p.idfabriek = f.idfabriek
        INNER JOIN voorraad v ON p.idvoorraad = v.idvoorraad
        INNER JOIN locatie l ON v.idvoorraad = l.idvoorraad
        ORDER BY b.DatumBesteld DESC
    ");
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<tr><td colspan='11'>Geen bestellingen gevonden.</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idbestellijst']}</td>
                <td>{$row['idproduct']}</td>
                <td>{$row['naam']}</td>
                <td>{$row['type']}</td>
                <td>{$row['naamfabriek']}</td>
                <td>{$row['besteld_aantal']}</td>
                <td>{$row['inkoopprijs']}</td>
                <td>{$row['verkoopprijs']}</td>
                <td>{$row['locatie']}</td>
                <td>{$row['DatumBesteld']}</td>
                <td>
                  <form method='POST' action='confirm_bestelling.php' onsubmit='return confirm(\"Weet je zeker dat je deze bestelling wilt bevestigen?\");'>
                    <input type='hidden' name='idbestellijst' value='{$row['idbestellijst']}'>
                    <input type='hidden' name='idproduct' value='{$row['idproduct']}'>
                    <input type='hidden' name='aantal' value='{$row['besteld_aantal']}'>
                    <input type='submit' value=' Bevestig'>
                  </form>
                </td>
              </tr>";
    }
}

$stmt->close();
?>
</table>
</body>
</html>
