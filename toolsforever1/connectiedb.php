<?php
$servername = "mysql";
$username = "root";
$password = "password";

try {
    $conn = new mysqli($servername, $username, $password, "toolsforever");
    if ($conn->connect_error) {
        error_log($conn->connect_error);
        exit("Connection DB failed1");
    }
} catch (Exception $e) {
    error_log($e);
    exit("Connection DB failed2");
}

return $conn;
?>

