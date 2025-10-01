<?php
include("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    
    $sql = $conn->prepare("INSERT INTO usuarios (usuario, email, password) VALUES (?, ?, ?)");
    if ($sql === false) {
        die("Error en prepare: " . $conn->error);
    }
    $sql->bind_param("sss", $usuario, $email, $password);

    if ($sql->execute()) {
       
        header("Location: login.php?registrado=1");
        exit();
    } else {
        $error = "Error al registrar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card p-4 shadow-lg">
        <h2 class="text-center">Registro</h2>

        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required pattern="[A-Za-z]+" title="Solo letras permitidas">
            </div>
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success">Registrarme</button>
                <a href="login.php" class="btn btn-secondary">Volver al Login</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>