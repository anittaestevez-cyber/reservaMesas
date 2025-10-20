<?php
session_start();
require_once 'conexion.php';

// Verificar si está logueado
if (!isset($_SESSION['admin_logueado'])) {
    if ($_POST && isset($_POST['usuario']) && isset($_POST['password'])) {
        $usuario = $_POST['usuario'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $admin = $stmt->fetch();
        
        if ($admin && $password === $admin['password']) {
        
            $_SESSION['admin_logueado'] = true;
            $_SESSION['admin_usuario'] = $usuario;
        } else {
            $error_login = "Usuario o contraseña incorrectos.";
        }
    }
    
    if (!isset($_SESSION['admin_logueado'])) {
        // Mostrar formulario de login
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin - Restaurante  Pollo Roky</title>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { background: linear-gradient(135deg, #f580f3ff 0%, #a28bbaff 100%); min-height: 100vh; }
                .login-card { margin-top: 100px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card login-card">
                            <div class="card-header text-center">
                                <h3>🔐 Panel Administrativo</h3>
                            </div>
                            <div class="card-body">
                                <?php if (isset($error_login)): ?>
                                    <div class="alert alert-danger"><?= $error_login ?></div>
                                <?php endif; ?>
                                
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Usuario</label>
                                        <input type="text" name="usuario" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Contraseña</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                                </form>
                                
                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        Demo: usuario = admin, contraseña = admin123
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-outline-light">🏠 Volver al Inicio</a>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Si llegamos aquí, el admin está logueado
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_POST) {
    if (isset($_POST['cancelar_reserva'])) {
        $id_reserva = $_POST['id_reserva'];
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id_reserva = ?");
        $stmt->execute([$id_reserva]);
        $mensaje = "Reserva cancelada correctamente.";
        $tipo_mensaje = "success";
    }
    
    if (isset($_POST['confirmar_reserva'])) {
        $id_reserva = $_POST['id_reserva'];
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'confirmada' WHERE id_reserva = ?");
        $stmt->execute([$id_reserva]);
        $mensaje = "Reserva confirmada correctamente.";
        $tipo_mensaje = "success";
    }
}

// Obtener reservas de hoy
$fecha_hoy = date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT r.*, c.nombre, c.telefono, c.email, m.numero_mesa, m.capacidad
    FROM reservas r
    JOIN clientes c ON r.id_cliente = c.id_cliente
    JOIN mesas m ON r.id_mesa = m.id_mesa
    WHERE r.fecha_reserva = ?
    ORDER BY r.hora_reserva ASC
");
$stmt->execute([$fecha_hoy]);
$reservas_hoy = $stmt->fetchAll();

// Obtener estadísticas
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM reservas WHERE fecha_reserva = ? AND estado = 'confirmada'");
$stmt->execute([$fecha_hoy]);
$total_reservas_hoy = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM mesas WHERE estado = 'disponible'");
$total_mesas = $stmt->fetchColumn();

// Obtener próximas reservas (7 días)
$fecha_limite = date('Y-m-d', strtotime('+7 days'));
$stmt = $pdo->prepare("
    SELECT r.*, c.nombre, c.telefono, m.numero_mesa
    FROM reservas r
    JOIN clientes c ON r.id_cliente = c.id_cliente
    JOIN mesas m ON r.id_mesa = m.id_mesa
    WHERE r.fecha_reserva BETWEEN ? AND ? AND r.estado = 'confirmada'
    ORDER BY r.fecha_reserva ASC, r.hora_reserva ASC
    LIMIT 10
");
$stmt->execute([$fecha_hoy, $fecha_limite]);
$proximas_reservas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Restaurante Pollo Roky</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { background: #8c509cff; min-height: 100vh; }
        .stats-card { border-left: 4px solid; }
        .stats-reservas { border-color: #007bff; }
        .stats-mesas { border-color: #86f86fff; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar text-white p-3">
                <h4>🍽️ Admin Panel</h4>
                <hr>
                <div class="mb-3">
                    <small>Logueado como:</small><br>
                    <strong><?= $_SESSION['admin_usuario'] ?></strong>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#hoy">📅 Reservas Hoy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#proximas">📋 Próximas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php" target="_blank">🏠 Ver Sitio</a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="?logout=1">🚪 Cerrar Sesión</a>
                    </li>
                </ul>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>📊 Panel de Control</h2>
                    <span class="text-muted"><?= date('d/m/Y H:i') ?></span>
                </div>

                <!-- Mensajes -->
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
                        <?= $mensaje ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card stats-card stats-reservas">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Reservas Hoy</h6>
                                        <h2 class="text-primary"><?= $total_reservas_hoy ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <span style="font-size: 2rem;">📅</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card stats-card stats-mesas">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Mesas Disponibles</h6>
                                        <h2 class="text-success"><?= $total_mesas ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <span style="font-size: 2rem;">🪑</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reservas de Hoy -->
                <div id="hoy" class="card mb-4">
                    <div class="card-header">
                        <h4>📅 Reservas de Hoy (<?= date('d/m/Y') ?>)</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($reservas_hoy): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Hora</th>
                                            <th>Cliente</th>
                                            <th>Teléfono</th>
                                            <th>Mesa</th>
                                            <th>Personas</th>
                                            <th>Estado</th>
                                            <th>Código</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($reservas_hoy as $reserva): ?>
                                            <tr>
                                                <td><strong><?= date('H:i', strtotime($reserva['hora_reserva'])) ?></strong></td>
                                                <td><?= htmlspecialchars($reserva['nombre']) ?></td>
                                                <td><?= $reserva['telefono'] ?></td>
                                                <td>Mesa <?= $reserva['numero_mesa'] ?></td>
                                                <td><?= $reserva['numero_personas'] ?></td>
                                                <td>
                                                    <?php if ($reserva['estado'] == 'confirmada'): ?>
                                                        <span class="badge bg-success">✅ Confirmada</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">❌ Cancelada</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><code><?= $reserva['codigo_reserva'] ?></code></td>
                                                <td>
                                                    <?php if ($reserva['estado'] == 'confirmada'): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="id_reserva" value="<?= $reserva['id_reserva'] ?>">
                                                            <button type="submit" name="cancelar_reserva" class="btn btn-sm btn-outline-danger"
                                                                    onclick="return confirm('¿Cancelar esta reserva?')">
                                                                Cancelar
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="id_reserva" value="<?= $reserva['id_reserva'] ?>">
                                                            <button type="submit" name="confirmar_reserva" class="btn btn-sm btn-outline-success">
                                                                Reactivar
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                📅 No hay reservas para hoy.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Próximas Reservas -->
                <div id="proximas" class="card">
                    <div class="card-header">
                        <h4>📋 Próximas Reservas (7 días)</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($proximas_reservas): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Cliente</th>
                                            <th>Teléfono</th>
                                            <th>Mesa</th>
                                            <th>Código</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($proximas_reservas as $reserva): ?>
                                            <tr>
                                                <td><?= date('d/m/Y', strtotime($reserva['fecha_reserva'])) ?></td>
                                                <td><?= date('H:i', strtotime($reserva['hora_reserva'])) ?></td>
                                                <td><?= htmlspecialchars($reserva['nombre']) ?></td>
                                                <td><?= $reserva['telefono'] ?></td>
                                                <td>Mesa <?= $reserva['numero_mesa'] ?></td>
                                                <td><code><?= $reserva['codigo_reserva'] ?></code></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                📋 No hay reservas próximas.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>