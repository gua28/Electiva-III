<?php
include("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

   
    $sql = $conn->prepare("SELECT * FROM usuarios WHERE usuario=? LIMIT 1");
    if ($sql === false) {
        die("Error en prepare: " . $conn->error);
    }
    $sql->bind_param("s", $usuario);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['usuario'] = $row['usuario'];
            header("Location: index.php"); 
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card p-4 shadow-lg">
        <h2 class="text-center">Iniciar Sesion</h2>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="alert alert-success">Registro exitoso Ahora inicia sesion</div>
        <?php endif; ?>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required pattern="[A-Za-z]+" title="Solo letras permitidas">
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Ingresar</button>
                <a href="registro.php" class="btn btn-secondary">Registrarme</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>