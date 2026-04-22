<?php
session_start();

$conn = new mysqli("localhost", "root", "", "it_support");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>