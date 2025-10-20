<?php
require_once 'conexion.php';

$fecha_consulta = $_GET['fecha'] ?? date('Y-m-d');
$hora_consulta = $_GET['hora'] ?? '';

// Obtener todas las mesas
$stmt = $pdo->query("SELECT * FROM mesas WHERE estado = 'disponible' ORDER BY numero_mesa");
$mesas = $stmt->fetchAll();

// Si hay fecha y hora específicas, verificar disponibilidad
$disponibilidad = [];
if ($fecha_consulta && $hora_consulta) {
    foreach ($mesas as $mesa) {
        $disponibilidad[$mesa['id_mesa']] = verificarDisponibilidad($pdo, $mesa['id_mesa'], $fecha_consulta, $hora_consulta);
    }
}

// Obtener reservas del día seleccionado para mostrar ocupación
$stmt = $pdo->prepare("
    SELECT r.hora_reserva, m.numero_mesa, c.nombre, r.numero_personas
    FROM reservas r
    JOIN mesas m ON r.id_mesa = m.id_mesa
    JOIN clientes c ON r.id_cliente = c.id_cliente
    WHERE r.fecha_reserva = ? AND r.estado = 'confirmada'
    ORDER BY r.hora_reserva, m.numero_mesa
");
$stmt->execute([$fecha_consulta]);
$reservas_del_dia = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilidad de Mesas - Restaurante El Buen Sabor</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { 
            background: linear-gradient(135deg, #c967aaff 0%, #f174a0ff 100%); 
            color: white; 
            padding: 40px 0; 
        }
        .mesa-disponible { 
            background: #d4edda; 
            border: 2px solid #37ca59ff; 
        }
        .mesa-ocupada { 
            background: #f3a4abff; 
            border: 2px solid #dc3545; 
        }
        .mesa-card {
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="hero text-center">
        <div class="container">
            <h1 class="h2">📅 Disponibilidad de Mesas</h1>
            <p>Consulta qué mesas están disponibles</p>
        </div>
    </div>

    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">🏠 Inicio</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">🍽️ Hacer Reserva</a>
                <a class="nav-link" href="consultar.php">🔍 Consultar Reserva</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Filtros -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form method="GET">
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label">Fecha</label>
                                    <input type="date" name="fecha" class="form-control" 
                                           value="<?= $fecha_consulta ?>" min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Hora (opcional)</label>
                                    <select name="hora" class="form-control">
                                        <option value="">Todas las horas</option>
                                        <?php for($h = 12; $h <= 22; $h++): ?>
                                            <?php for($m = 0; $m < 60; $m += 30): ?>
                                                <?php $hora = sprintf("%02d:%02d", $h, $m); ?>
                                                <option value="<?= $hora ?>" <?= $hora_consulta == $hora ? 'selected' : '' ?>>
                                                    <?= $hora ?>
                                                </option>
                                            <?php endfor; ?>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        🔍 Consultar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resultados para hora específica -->
        <?php if ($hora_consulta): ?>
            <div class="row">
                <div class="col-12">
                    <h3>Disponibilidad para el <?= date('d/m/Y', strtotime($fecha_consulta)) ?> a las <?= $hora_consulta ?></h3>
                    <div class="row">
                        <?php foreach ($mesas as $mesa): ?>
                            <?php $esta_disponible = $disponibilidad[$mesa['id_mesa']]; ?>
                            <div class="col-md-3">
                                <div class="mesa-card <?= $esta_disponible ? 'mesa-disponible' : 'mesa-ocupada' ?>">
                                    <h5>Mesa <?= $mesa['numero_mesa'] ?></h5>
                                    <p>Hasta <?= $mesa['capacidad'] ?> personas</p>
                                    <p class="mb-0">
                                        <?= $esta_disponible ? '✅ Disponible' : '❌ Ocupada' ?>
                                    </p>
                                    <?php if ($esta_disponible): ?>
                                        <a href="index.php#reservar" class="btn btn-sm btn-success mt-2">
                                            Reservar
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Reservas del día -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>📋 Reservas para el <?= date('d/m/Y', strtotime($fecha_consulta)) ?></h3>
                <?php if ($reservas_del_dia): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Hora</th>
                                    <th>Mesa</th>
                                    <th>Cliente</th>
                                    <th>Personas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservas_del_dia as $reserva): ?>
                                    <tr>
                                        <td><?= date('H:i', strtotime($reserva['hora_reserva'])) ?></td>
                                        <td>Mesa <?= $reserva['numero_mesa'] ?></td>
                                        <td><?= htmlspecialchars($reserva['nombre']) ?></td>
                                        <td><?= $reserva['numero_personas'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        📅 No hay reservas para esta fecha. ¡Todas las mesas están disponibles!
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Información general de mesas -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>🏢 Nuestras Mesas</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($mesas as $mesa): ?>
                                <div class="col-md-2 col-sm-4 col-6 mb-3">
                                    <div class="text-center border rounded p-2">
                                        <strong>Mesa <?= $mesa['numero_mesa'] ?></strong><br>
                                        <small><?= $mesa['capacidad'] ?> personas</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="mesa-card mesa-disponible d-inline-block me-2" style="width: 30px; height: 20px; margin: 0;"></div>
                                        <span>Mesa disponible</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="mesa-card mesa-ocupada d-inline-block me-2" style="width: 30px; height: 20px; margin: 0;"></div>
                                        <span>Mesa ocupada</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón para hacer reserva -->
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">
                🍽️ Hacer una Reserva
            </a>
        </div>
    </div>

       <footer class="bg-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <!-- Información del restaurante -->
                <div class="col-md-8">
                    <h5>🍽️ Restaurante Pollo Roky🐤</h5>
                    <p class="mb-1">📍 Dirección: Calle Principal satelite #123, Ciudad</p>
                    <p class="mb-1">📞 Teléfono: (591) 608-54563</p>
                    <p class="mb-1">🕐 Horario: Lunes a Domingo 09:00 - 17:00</p>
                </div>
                
                <!-- Acceso Administrativo -->
                <div class="col-md-4">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">🔐 Acceso Administrativo</h6>
                        </div>
                        <div class="card-body text-center p-3">
                            <p class="small mb-2">Panel de administración del restaurante</p>
                            <a href="admin.php" class="btn btn-outline-warning btn-sm">
                                👨‍💼 Ingresar como Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="mt-3">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Restaurante Pollo Roky - Sistema de Reservas</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>                      