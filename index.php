<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>InsecureNotes</title>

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

.box{
    width:420px;
    padding:40px;
    border-radius:20px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 0 30px rgba(139,92,246,0.4);
    text-align:center;
}

h1{
    font-size:40px;
    margin-bottom:10px;
    color:#a78bfa;
}

p{
    font-size:15px;
    color:#c4b5fd;
    margin-bottom:30px;
}

.btn{
    display:block;
    margin:12px 0;
    padding:14px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
    font-size:17px;
    transition:0.3s;
}

.reg{
    background:linear-gradient(90deg,#7c3aed,#a78bfa);
    color:white;
}

.log{
    background:transparent;
    border:1px solid #a78bfa;
    color:#a78bfa;
}

.btn:hover{
    transform:scale(1.05);
    box-shadow:0 0 15px #a78bfa;
}

.footer{
    margin-top:25px;
    font-size:12px;
    color:#8b5cf6;
}
</style>
</head>

<body>

<div class="box">
    <h1>⚡ InsecureNotes</h1>
    <p>Simulación de aplicación vulnerable para pruebas de seguridad</p>

    <a href="registro.php" class="btn reg">🧾 Crear cuenta</a>
    <a href="login.php" class="btn log">🔐 Iniciar sesión</a>

    <div class="footer">
        PHP puro + PostgreSQL
    </div>
</div>

</body>
</html>