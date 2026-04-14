<?php
include("../config.php");

$id = $_POST['id'];

$query = "DELETE FROM notas WHERE id = $id";

pg_query($conn, $query);

header("Location: index.php");
?>