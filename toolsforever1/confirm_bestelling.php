<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = require_once "connectiedb.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idbestellijst = $_POST['idbestellijst'];
    $idproduct = $_POST['idproduct'];
    $aantal = $_POST['aantal'];

    $update = $conn->prepare("UPDATE product SET aantal = aantal + ? WHERE idproduct = ?");
    $update->bind_param("ii", $aantal, $idproduct);
    $update->execute();

    if ($update->affected_rows === 0) {
        echo "<p style='color:red;'>⚠️ Geen product gevonden met ID $idproduct of geen wijziging doorgevoerd.</p>";
        exit();
    }
    $update->close();

    $delete = $conn->prepare("DELETE FROM bestellijst WHERE idbestellijst = ?");
    $delete->bind_param("i", $idbestellijst);
    $delete->execute();
    $delete->close();

    header("Location: bestellingslijst.php?success=1");
    exit();
} else {
    header("Location: bestellingslijst.php");
    exit();
}
?>
