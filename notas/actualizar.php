<?php
include("../config.php");

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];

$query = "UPDATE notas
          SET titulo='$titulo',
              contenido='$contenido'
          WHERE id=$id";

pg_query($conn, $query);

header("Location: index.php");
?>