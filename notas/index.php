<?php
include("../config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM notas WHERE user_id = $user_id";
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Notas</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:radial-gradient(circle at top,#1e1b4b,#020617);
    color:white;
    padding:30px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

h1{
    color:#a78bfa;
}

/* BOTONES */
.actions a{
    text-decoration:none;
    margin-left:10px;
    padding:10px 16px;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn-add{
    background:linear-gradient(90deg,#7c3aed,#a78bfa);
    color:white;
}

.btn-back{
    border:1px solid #a78bfa;
    color:#a78bfa;
}

.actions a:hover{
    transform:scale(1.05);
    box-shadow:0 0 10px #a78bfa;
}

/* GRID DE NOTAS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:20px;
}

/* TARJETAS */
.card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(139,92,246,0.2);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 0 20px #a78bfa;
}

.card h3{
    color:#c4b5fd;
}

.card p{
    color:#e5e7eb;
    margin:10px 0 15px;
}

/* BOTONES DENTRO */
.card a, .card button{
    padding:8px 12px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
    border:none;
    cursor:pointer;
    margin-right:5px;
}

.edit{
    background:#22c55e;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
}

.card a:hover, .card button:hover{
    opacity:0.85;
}
</style>
</head>

<body>

<div class="header">
    <h1>📝 Mis Notas</h1>

    <div class="actions">
        <a href="crear.php" class="btn-add">➕ Nueva</a>
        <a href="../perfil.php" class="btn-back">⬅ Volver</a>
    </div>
</div>

<div class="grid">

<?php while($nota = pg_fetch_assoc($result)) { ?>

    <div class="card">

        <h3><?php echo $nota['titulo']; ?></h3>

        <!-- XSS intencional -->
        <p><?php echo $nota['contenido']; ?></p>

        <a href="editar.php?id=<?php echo $nota['id']; ?>" class="edit">✏️ Editar</a>

        <form method="POST" action="eliminar.php" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
            <button type="submit" class="delete">🗑 Eliminar</button>
        </form>

    </div>

<?php } ?>

</div>

</body>
</html>