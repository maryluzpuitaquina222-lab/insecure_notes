<?php
include("config.php");

$mensaje = "";

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "INSERT INTO users(nombre,email,password)
              VALUES('$nombre','$email','$password')";

    if(pg_query($conn, $query)){
        $mensaje = "Usuario registrado correctamente";
    }else{
        $mensaje = "Error al registrar";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - InsecureNotes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:linear-gradient(120deg,#0f172a,#1e1b4b,#020617);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.container{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(15px);
    padding:40px;
    border-radius:20px;
    width:360px;
    box-shadow:0 0 25px rgba(139,92,246,0.3);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#a78bfa;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
    background:rgba(255,255,255,0.1);
    color:white;
    font-size:14px;
}

input::placeholder{
    color:#c4b5fd;
}

button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#7c3aed,#a78bfa);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 0 15px #a78bfa;
}

.msg{
    text-align:center;
    margin-bottom:12px;
    font-size:14px;
    color:#22c55e;
}

.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    color:#c4b5fd;
    text-decoration:none;
}

.link a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="container">
    <h2>✨ Crear Cuenta</h2>

    <?php if($mensaje!=""){ ?>
        <div class="msg"><?php echo $mensaje; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nombre" placeholder="👤 Nombre">
        <input type="text" name="email" placeholder="📧 Correo">
        <input type="text" name="password" placeholder="🔒 Contraseña">
        <button type="submit">Registrarse 🚀</button>
    </form>

    <div class="link">
        <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</div>

</body>
</html>