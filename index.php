<?php
include("db.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$sql = $conn->prepare("SELECT id FROM usuarios WHERE usuario=? LIMIT 1");
$sql->bind_param("s", $_SESSION['usuario']);
$sql->execute();
$result = $sql->get_result();
$user = $result->fetch_assoc();
$usuario_id = $user['id'];

$mensaje = "";

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) {
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];

    $sql = $conn->prepare("INSERT INTO compras (usuario_id, producto, cantidad) VALUES (?, ?, ?)");
    $sql->bind_param("isi", $usuario_id, $producto, $cantidad);

    if ($sql->execute()) {
        $mensaje = "<div class='alert alert-success'>Producto agregado a la lista de compras</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al agregar el producto</div>";
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = $conn->prepare("DELETE FROM compras WHERE id=? AND usuario_id=?");
    $sql->bind_param("ii", $id, $usuario_id);
    if ($sql->execute()) {
        $mensaje = "<div class='alert alert-warning'>Producto eliminado</div>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar'])) {
    $id = $_POST['id'];
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];

    $sql = $conn->prepare("UPDATE compras SET producto=?, cantidad=? WHERE id=? AND usuario_id=?");
    $sql->bind_param("siii", $producto, $cantidad, $id, $usuario_id);

    if ($sql->execute()) {
        $mensaje = "<div class='alert alert-info'>Producto actualizado</div>";
    }
}

$sql = $conn->prepare("SELECT id, producto, cantidad, fecha FROM compras WHERE usuario_id=? ORDER BY fecha DESC");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$compras = $sql->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Deportiva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-lg p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Bienvenido <?php echo $_SESSION['usuario']; ?></h2>
            <a href="?logout=1" class="btn btn-danger">Cerrar sesión</a>
        </div>
        <hr>

        <?php if (!empty($mensaje)) echo $mensaje; ?>

        <form method="POST" class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Producto deportivo</label>
                    <input type="text" name="producto" class="form-control" placeholder="Ejemplo: Balón de fútbol" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" min="1" value="1" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" name="agregar" class="btn btn-success w-100">Agregar</button>
                </div>
            </div>
        </form>

        <h3 class="text-center">Mi Lista de Compras</h3>
        <div class="table-responsive">
            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($compras->num_rows > 0): ?>
                        <?php while ($row = $compras->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['producto']; ?></td>
                                <td><?php echo $row['cantidad']; ?></td>
                                <td><?php echo $row['fecha']; ?></td>
                                <td class="text-center">

                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editar<?php echo $row['id']; ?>">Editar</button>
                                    
                                    <a href="?eliminar=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                                </td>
                            </tr>

                            
                            <div class="modal fade" id="editar<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar Producto</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Producto</label>
                                                    <input type="text" name="producto" class="form-control" value="<?php echo $row['producto']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Cantidad</label>
                                                    <input type="number" name="cantidad" class="form-control" value="<?php echo $row['cantidad']; ?>" min="1" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="editar" class="btn btn-success">Guardar cambios</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No has agregado productos aun</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>