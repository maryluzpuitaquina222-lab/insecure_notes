<?php include("../config.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nueva Nota</title>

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
    border-radius:18px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 0 25px rgba(139,92,246,0.4);
}

/* TITULO */
h2{
    text-align:center;
    color:#a78bfa;
    margin-bottom:20px;
}

/* INPUTS */
input, textarea{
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

textarea{
    min-height:120px;
    resize:none;
}

input::placeholder, textarea::placeholder{
    color:#c4b5fd;
}

/* BOTÓN */
button{
    width:100%;
    padding:12px;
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

/* LINK */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#c4b5fd;
    text-decoration:none;
}

.back:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="box">
    <h2>✨ Nueva Nota</h2>

    <form method="POST" action="guardar.php">
        <input name="titulo" placeholder="📝 Título">
        <textarea name="contenido" placeholder="✏️ Escribe tu nota aquí..."></textarea>
        <button type="submit">Guardar 🚀</button>
    </form>

    <a href="index.php" class="back">⬅ Volver</a>
</div>

</body>
</html>