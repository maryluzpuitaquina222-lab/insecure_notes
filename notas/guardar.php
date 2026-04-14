<?php
include("../config.php");

$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];
$user_id = $_SESSION['user_id'];

$query = "INSERT INTO notas(titulo,contenido,user_id)
          VALUES('$titulo','$contenido',$user_id)";

$result = pg_query($conn, $query);

if(!$result){
    echo "<h2>Error SQL:</h2>";
    echo pg_last_error($conn);
}else{
    header("Location: index.php");
}
?>