<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  <link rel="stylesheet" href="toolsforeverCSS.css">
</head>
<body>
<div style="display: flex; gap: 20px; align-items: center;">
<h1><a href="overzichtscherm.php">Voorraad</a></h1>
<h3><a href="voorraad_almere.php">Almere</a></h1>
<h3><a href="voorraad_rotterdam.php">Rotterdam</a></h1>
<h3><a href="voorraad_eindhoven.php">Eindhoven</a></h1>
<h3><a href='toevoegen.php'>Product toevoegen</a></h2>
<h3><a href='delete_overzichtscherm.php'>Product verwijderen</a></h2>
<h3><a href='bestel_product.php'>Product bestellen</a></h3>
<h3><a href='bestellingslijst.php'>Bestellingen</a></h2>
<h4><a href="logout.php">Logout</a></h4>
</div>

<br>

  <?php
  $conn = require_once "connectiedb.php";
 
  echo "<table>
  <tr>
  <th>ID product</th>
  <th>Product</th>
  <th>Type</th>
  <th>Fabriek</th>
  <th>Aantal</th>
  <th>Inkoopprijs</th>
  <th>Verkoopprijs</th>
  <th>Locatie</th>
  <th>Verwijderen</th>

  </tr>";

  $stmt = $conn->prepare("SELECT product.idproduct, product.naam, product.type, fabriek.naamfabriek, product.aantal, product.inkoopprijs, product.verkoopprijs, locatie.plaats
  FROM voorraad
  INNER JOIN product
  ON voorraad.idvoorraad = product.idvoorraad
  INNER JOIN locatie
  ON voorraad.idvoorraad = locatie.idvoorraad
  INNER JOIN fabriek
  ON product.idfabriek = fabriek.idfabriek
   ");

  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows === 0) exit('No rows');

  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['idproduct'] . "</td>";
    echo "<td>" . $row['naam'] . "</td>";
    echo "<td>" . $row['type'] . "</td>";
    echo "<td>" . $row['naamfabriek'] . "</td>";
    echo "<td>" . $row['aantal'] . "</td>";
    echo "<td>" . $row['inkoopprijs'] . "</td>"; 
    echo "<td>" . $row['verkoopprijs'] . "</td>";
    echo "<td>" . $row['plaats'] . "</td>";
    echo "<td> <a href='delete.php?idproduct=" . $row['idproduct'] . "'>Product verwijderen</a> </td>";

   
    echo "</tr>";
  }

  echo "</table>";
  $stmt->close();
  ?>
</body>

</html>