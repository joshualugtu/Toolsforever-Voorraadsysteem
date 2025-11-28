<?php

require_once "connectiedb.php";

$idproduct = $_POST['idproduct'];
$aantal = $_POST['aantal'];

$stmt = $conn->prepare("UPDATE product SET aantal = ? WHERE idproduct = ?");
$stmt->bind_param("ii", $aantal, $idproduct);
$stmt->execute();

$conn->close();
header("Location: overzichtscherm.php");
exit;
?>