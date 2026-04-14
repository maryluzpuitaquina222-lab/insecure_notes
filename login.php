<?php
include("config.php");

$mensaje = "";

if ($_POST) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users
              WHERE email='$email'
              AND password='$password'";

    $result = pg_query($conn, $query);

    if (pg_num_rows($result) > 0) {
        $user = pg_fetch_assoc($result);

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];

        header("Location: perfil.php");
        exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - InsecureNotes</title>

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
    width:350px;
    padding:35px;
    border-radius:18px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 0 25px rgba(139,92,246,0.4);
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

.error{
    text-align:center;
    margin-bottom:10px;
    color:#f87171;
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

<div class="box">
    <h2>🔐 Iniciar Sesión</h2>

    <?php if($mensaje!=""){ ?>
        <div class="error"><?php echo $mensaje; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="email" placeholder="📧 Correo">
        <input type="password" name="password" placeholder="🔒 Contraseña">
        <button type="submit">Ingresar 🚀</button>
    </form>

    <div class="link">
        <a href="registro.php">¿No tienes cuenta? Crear una</a>
    </div>
</div>

</body>
</html>