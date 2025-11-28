<?php

require_once ('connectiedb.php');

$idproduct = $_POST['idproduct'] ?? null;
$naam = $_POST['naam'] ?? null;
$type = $_POST['type'] ?? null;
$fabriek = $_POST['fabriek'] ?? null;
$aantal = $_POST['aantal'] ?? null;
$inkoopprijs = $_POST['inkoopprijs'] ?? null;
$verkoopprijs = $_POST['verkoopprijs'] ?? null;
$locatie = $_POST['locatie'] ?? null;
$idvoorraad = $_POST['idvoorraad'] ?? null;
$idfabriek = $_POST['idvoorraad'] ?? null;

    
    $stmt = $conn->prepare("INSERT INTO product (product.idproduct, product.naam, product.type, product.aantal, product.inkoopprijs, product.verkoopprijs, product.idvoorraad, product.idfabriek) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $idproduct, $naam, $type, $aantal, $inkoopprijs, $verkoopprijs, $idvoorraad, $idfabriek);

    $stmt2 = $conn->prepare("INSERT INTO locatie (locatie.plaats) VALUES (?)");
    $stmt2->bind_param("s", $locatie);

    $stmt3 = $conn->prepare("INSERT INTO fabriek (fabriek.naamfabriek) VALUES (?)");
    $stmt3->bind_param("s", $fabriek);

    if (!$stmt->execute()) {
echo "error: " . stmt->error;
exit();
    }else{
        header("Location: overzichtscherm.php");
    }

    if (!$stmt2->execute()) {
        echo "error: " . stmt2->error;
        exit();
            }else{
                header("Location: overzichtscherm.php");
            }

            if (!$stmt3->execute()) {
                echo "error: " . stmt3->error;
                exit();
                    }else{
                        header("Location: overzichtscherm.php");
                    }



stmt->close();
$conn->close();
?>