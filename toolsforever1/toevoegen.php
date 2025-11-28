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
    <title>Nieuwe product toevoegen</title>
</head>
<body>
<form action="toevoegencode.php" method="POST">
<label for="idproduct">Idproduct:</label>
<input type="text" id="idproduct" name="idproduct" required>
  <br>
  <label for="naam">Naam:</label>
  <input type="text" id="naam" name="naam" required>
  <br>
  <label for="type">Type:</label>
  <input type="text" id="type" name="type" required>
  <br>  
  <label for="fabriek">Fabriek:</label>
  <input type="text" id="fabriek" name="fabriek" required>
  <br>
  <label for="aantal">Aantal:</label>
  <input type="text" id="aantal" name="aantal" required>
  <br>
  <label for="inkoopprijs">Inkoopprijs:</label>
  <input type="text" id="inkoopprijs" name="inkoopprijs" required>
  <br>
  <label for="verkoopprijs">Verkoopprijs:</label>
  <input type="text" id="verkoopprijs" name="verkoopprijs" required>
  <br>
  <label for="locatie">Locatie:</label>
  <input type="text" id="locatie" name="locatie" required>
  <br> 
  <label for="idvoorraad">Idvoorraad:</label>
  <input type="text" id="idvoorraad" name="idvoorraad" required>
  <br> 
  <label for="idfabriek">Idfabriek:</label>
  <input type="text" id="idfabriek" name="idfabriek" required>
  <br> 
  <button type="submit">Submit</button>

  <h4><a href="overzichtscherm.php">Terug naar voorraad</a></h1>

</body>
</html>
