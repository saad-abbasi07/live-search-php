<?php
$conn = new mysqli("localhost", "root", "", "live_search");

if (isset($_POST['name'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $conn->query("INSERT INTO search_history (name) VALUES ('$name')");
}
?>
