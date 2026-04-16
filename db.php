<?php
$conn = new mysqli("localhost", "root", "", "tuocognome_biblioteca");
if ($conn->connect_error) {
    die("BOMBOCLAAT: " . $conn->connect_error);
}
?>