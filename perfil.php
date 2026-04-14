<?php
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil - InsecureNotes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:radial-gradient(circle at top,#1e1b4b,#020617);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* CONTENEDOR */
.box{
    width:420px;
    padding:35px;
    border-radius:20px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 0 25px rgba(139,92,246,0.4);
    text-align:center;
}

/* TITULO */
h1{
    color:#a78bfa;
    margin-bottom:10px;
}

/* TEXTO */
p{
    color:#c4b5fd;
    margin-bottom:25px;
    font-size:18px;
}

/* BOTONES */
a{
    display:block;
    text-decoration:none;
    margin:10px 0;
    padding:12px;
    border-radius:12px;
    font-weight:bold;
    transition:0.3s;
}

/* BOTON NOTAS */
.btn-notas{
    background:linear-gradient(90deg,#7c3aed,#a78bfa);
    color:white;
}

/* BOTON LOGOUT */
.btn-logout{
    border:1px solid #ef4444;
    color:#ef4444;
}

/* HOVER */
a:hover{
    transform:scale(1.05);
    box-shadow:0 0 15px #a78bfa;
}
</style>
</head>

<body>

<div class="box">
    <h1>👤 Mi Perfil</h1>

    <p>Bienvenido <?php echo $_SESSION['nombre']; ?></p>

    <a href="notas/index.php" class="btn-notas">📝 Mis Notas</a>
    <a href="logout.php" class="btn-logout">🚪 Cerrar Sesión</a>
</div>

</body>
</html>