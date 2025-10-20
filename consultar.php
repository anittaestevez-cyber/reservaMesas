<?php
require_once 'conexion.php';

$reserva = null;
$mensaje = '';
$tipo_mensaje = '';

if ($_POST) {
    $codigo = trim($_POST['codigo_reserva']);
    $telefono = trim($_POST['telefono']);
    
    if (empty($codigo) || empty($telefono)) {
        $mensaje = "Por favor ingresa el código de reserva y el teléfono.";
        $tipo_mensaje = "error";
    } else {
        $stmt = $pdo->prepare("
            SELECT r.*, c.nombre, c.telefono, c.email, m.numero_mesa, m.capacidad
            FROM reservas r
            JOIN clientes c ON r.id_cliente = c.id_cliente
            JOIN mesas m ON r.id_mesa = m.id_mesa
            WHERE r.codigo_reserva = ? AND c.telefono = ?
        ");
        $stmt->execute([$codigo, $telefono]);
        $reserva = $stmt->fetch();
        
        if (!$reserva) {
            $mensaje = "No se encontró ninguna reserva con ese código y teléfono.";
            $tipo_mensaje = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Reserva - Restaurante Pollo Roky🐤</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { 
            background: linear-gradient(135deg, #da83ebff 0%, #eb8adeff 100%); 
            color: white; 
            padding: 40px 0; 
        }
        .mensaje-error { 
            background: #e2838aff; 
            border: 1px solid #df70cdff; 
            color: #d912a1ff; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 20px 0; 
        }
        .reserva-detalles {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="hero text-center">
        <div class="container">
            <h1 class="h2">🔍 Consultar Reserva</h1>
            <p>Ingresa tu código de reserva y teléfono</p>
        </div>
    </div>

    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">🏠 Inicio</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">🍽️ Hacer Reserva</a>
                <a class="nav-link" href="disponibilidad.php">📅 Ver Disponibilidad</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Mensajes de error -->
        <?php if ($mensaje && $tipo_mensaje == 'error'): ?>
            <div class="mensaje-error">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!-- Formulario de búsqueda -->
                <div class="card">
                    <div class="card-header">
                        <h3>🔍 Buscar Reserva</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Código de Reserva</label>
                                <input type="text" name="codigo_reserva" class="form-control" 
                                       placeholder="Ej: RES123456" required
                                       value="<?= $_POST['codigo_reserva'] ?? '' ?>"
                                       style="text-transform: uppercase;">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control" 
                                       placeholder="Ingresa tu teléfono" required
                                       value="<?= $_POST['telefono'] ?? '' ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                🔍 Buscar Reserva
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mostrar reserva si se encuentra -->
        <?php if ($reserva): ?>
            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">
                    <div class="reserva-detalles">
                        <div class="text-center mb-4">
                            <?php if ($reserva['estado'] == 'confirmada'): ?>
                                <h2 class="text-success">✅ Reserva Confirmada</h2>
                            <?php else: ?>
                                <h2 class="text-danger">❌ Reserva Cancelada</h2>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>📋 Detalles de la Reserva</h5>
                                <p><strong>Código:</strong> <?= $reserva['codigo_reserva'] ?></p>
                                <p><strong>Mesa:</strong> <?= $reserva['numero_mesa'] ?></p>
                                <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($reserva['fecha_reserva'])) ?></p>
                                <p><strong>Hora:</strong> <?= date('H:i', strtotime($reserva['hora_reserva'])) ?></p>
                                <p><strong>Personas:</strong> <?= $reserva['numero_personas'] ?></p>
                                <p><strong>Capacidad Mesa:</strong> Hasta <?= $reserva['capacidad'] ?> personas</p>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>👤 Datos del Cliente</h5>
                                <p><strong>Nombre:</strong> <?= htmlspecialchars($reserva['nombre']) ?></p>
                                <p><strong>Teléfono:</strong> <?= $reserva['telefono'] ?></p>
                                <?php if ($reserva['email']): ?>
                                    <p><strong>Email:</strong> <?= htmlspecialchars($reserva['email']) ?></p>
                                <?php endif; ?>
                                <p><strong>Reservado el:</strong> <?= date('d/m/Y H:i', strtotime($reserva['fecha_creacion'])) ?></p>
                            </div>
                        </div>
                        
                        <?php if ($reserva['estado'] == 'confirmada'): ?>
                            <div class="alert alert-success mt-3">
                                <strong>🎉 ¡Tu reserva está confirmada!</strong><br>
                                Te esperamos en el restaurante. Si necesitas hacer algún cambio, 
                                contacta al (591) 608-54563.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger mt-3">
                                <strong>❌ Reserva cancelada</strong><br>
                                Esta reserva ha sido cancelada. Puedes hacer una nueva reserva en nuestra página principal.
                            </div>
                        <?php endif; ?>
                        
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary">
                                🏠 Volver al Inicio
                            </a>
                            <a href="disponibilidad.php" class="btn btn-outline-secondary">
                                📅 Ver Disponibilidad
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Información adicional -->
        <?php if (!$reserva && !$_POST): ?>
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4>💡 ¿Cómo consultar tu reserva?</h4>
                            <p class="mb-3">Necesitas dos datos que recibiste cuando hiciste la reserva:</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="p-3 border rounded">
                                        <h6>🎫 Código de Reserva</h6>
                                        <p class="small mb-0">Ejemplo: RES123456</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded">
                                        <h6>📱 Tu Teléfono</h6>
                                        <p class="small mb-0">El mismo que usaste al reservar</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <p class="text-muted">
                                    ¿No tienes tu código? Contacta al restaurante: (591) 608-54563
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <footer class="bg-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <!-- Información del restaurante -->
                <div class="col-md-8">
                    <h5>🍽️ Restaurante El Buen Sabor</h5>
                    <p class="mb-1">📍 Dirección: Calle Principal #123, Ciudad</p>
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
                <p class="mb-0">&copy; 2025 Restaurante Pollo Roky🐤 - Sistema de Reservas</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Convertir código a mayúsculas automáticamente
        document.querySelector('input[name="codigo_reserva"]').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>