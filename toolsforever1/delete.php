<?php

require_once "connectiedb.php";


$idproduct = $_GET['idproduct'] ?? null;

if ($id) {
 
    $stmt = $conn->prepare("DELETE FROM gebruikers WHERE idproduct = ?");
    $stmt->bind_param("i", $idproduct);

    if ($stmt->execute()) {
  
        header("Location: indexApp.php");
        echo "Gegevens succesvol verwijderd!";
        exit;
    } else {
        echo "Fout bij het verwijderen van gegevens: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Fout: Geen ID opgegeven voor verwijderen.";
}

$conn->close();
?>