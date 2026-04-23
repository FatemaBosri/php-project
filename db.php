<?php
$conn = new mysqli("localhost", "root", "", "test_app");

if ($conn->connect_error) {
    die("Connection failed");
}
?>