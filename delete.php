<?php
include "db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM requests WHERE id=$id");

header("Location: requests.php");
?>