<?php
session_start();

$conn = require_once "connectiedb.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idproduct = intval($_POST['idproduct']);
    $aantal = intval($_POST['aantal']);

    if ($aantal <= 0) {
        exit("Aantal moet groter zijn dan 0.");
    }

    $stmt = $conn->prepare("INSERT INTO bestellijst (idproduct, aantal, DatumBesteld) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $idproduct, $aantal);

    if ($stmt->execute()) {
        echo "Bestelling geplaatst!";
    } else {
        echo "Fout bij plaatsen bestelling: " . $stmt->error;
    }

    $stmt->close();
}
?>
