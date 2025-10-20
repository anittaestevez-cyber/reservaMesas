<?php
require_once 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';
$codigo_reserva = '';

// Procesar formulario de reserva
if ($_POST && isset($_POST['hacer_reserva'])) {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $numero_personas = $_POST['numero_personas'];
    $id_mesa = $_POST['id_mesa'];
    
    try {
        // Verificar disponibilidad
        if (verificarDisponibilidad($pdo, $id_mesa, $fecha, $hora)) {
            // Insertar o actualizar cliente
            $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE email = ?");
            $stmt->execute([$email]);
            $cliente = $stmt->fetch();
            
            if ($cliente) {
                $id_cliente = $cliente['id_cliente'];
                // Actualizar datos del cliente
                $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, telefono = ? WHERE id_cliente = ?");
                $stmt->execute([$nombre, $telefono, $id_cliente]);
            } else {
                // Insertar nuevo cliente
                $stmt = $pdo->prepare("INSERT INTO clientes (nombre, telefono, email) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $telefono, $email]);
                $id_cliente = $pdo->lastInsertId();
            }
            
            // Crear reserva
            $codigo_reserva = generarCodigoReserva();
            $stmt = $pdo->prepare("
                INSERT INTO reservas (id_cliente, id_mesa, fecha_reserva, hora_reserva, numero_personas, codigo_reserva, estado) 
                VALUES (?, ?, ?, ?, ?, ?, 'confirmada')
            ");
            $stmt->execute([$id_cliente, $id_mesa, $fecha, $hora, $numero_personas, $codigo_reserva]);
            
            $mensaje = "¡Reserva confirmada exitosamente! Tu código es: <strong>$codigo_reserva</strong>. Guárdalo para consultar tu reserva.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Lo sentimos, esa mesa ya está reservada para esa fecha y hora. Por favor elige otra opción.";
            $tipo_mensaje = "danger";
        }
    } catch (Exception $e) {
        $mensaje = "Error al procesar la reserva: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// Obtener mesas disponibles
$stmt = $pdo->query("SELECT * FROM mesas WHERE estado = 'disponible' ORDER BY numero_mesa");
$mesas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante Pollo Roky 🐤 - Reserva tu Mesa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #f580f3ff;
            --secondary-color: #a28bbaff;
            --accent-color: #8c509cff;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
        }
        
        .hero-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 60px 0;
            border-radius: 20px;
            margin: 30px 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        
        .hero-title {
            color: var(--accent-color);
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            color: #666;
            font-size: 1.3rem;
            margin-bottom: 30px;
        }
        
        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .reservation-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin: 30px 0;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--accent-color);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 12px 40px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 25px;
            transition: transform 0.3s;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        }
        
        .mesa-option {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            margin: 5px 0;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        
        .mesa-option:hover {
            border-color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(245, 128, 243, 0.3);
        }
        
        .mesa-option input[type="radio"]:checked + label {
            border-color: var(--accent-color);
            background: rgba(140, 80, 156, 0.1);
        }
        
        .info-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
        }
        
        .icon-feature {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .feature-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
            margin-bottom: 20px;
        }
        
        footer {
            background: rgba(255, 255, 255, 0.95);
            margin-top: 50px;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                🍗 Pollo Roky
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#reservar">🍽️ Reservar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="disponibilidad.php">📅 Disponibilidad</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="consultar.php">🔍 Consultar Reserva</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section text-center animate__animated animate__fadeIn">
            <h1 class="hero-title">🍗 Restaurante Pollo Roky 🐤</h1>
            <p class="hero-subtitle">El mejor pollo a la broaster de Santa Cruz</p>
            <p class="text-muted">Reserva tu mesa y disfruta de una experiencia única</p>
            <div class="mt-4">
                <a href="#reservar" class="btn btn-primary btn-lg">
                    📝 Hacer una Reserva
                </a>
            </div>
        </div>

        <!-- Mensaje de confirmación -->
        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show animate__animated animate__bounceIn" role="alert">
                <?= $mensaje ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Características -->
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-feature">🍗</div>
                    <h5>Pollo de Calidad</h5>
                    <p>El mejor pollo a la broaster preparado con receta secreta</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-feature">⏰</div>
                    <h5>Reserva Fácil</h5>
                    <p>Sistema rápido y sencillo de reservas</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-feature">🎉</div>
                    <h5>Ambiente Familiar</h5>
                    <p>Perfecto para compartir con familia y amigos</p>
                </div>
            </div>
        </div>

        <!-- Formulario de Reserva -->
        <div id="reservar" class="reservation-card animate__animated animate__fadeInUp">
            <h2 class="text-center mb-4" style="color: var(--accent-color);">
                📝 Realiza tu Reserva
            </h2>
            
            <form method="POST" id="formReserva">
                <div class="row">
                    <!-- Datos del Cliente -->
                    <div class="col-md-6">
                        <h5 class="mb-3">👤 Tus Datos</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" required 
                                   placeholder="midori moron">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Teléfono *</label>
                            <input type="tel" name="telefono" class="form-control" required 
                                   placeholder="60854563">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required 
                                   placeholder="correo@ejemplo.com">
                        </div>
                    </div>
                    
                    <!-- Datos de la Reserva -->
                    <div class="col-md-6">
                        <h5 class="mb-3">📅 Detalles de la Reserva</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Fecha *</label>
                            <input type="date" name="fecha" class="form-control" required 
                                   min="<?= date('Y-m-d') ?>" 
                                   max="<?= date('Y-m-d', strtotime('+30 days')) ?>"
                                   onchange="verificarDisponibilidad()">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Hora *</label>
                            <select name="hora" class="form-control" required onchange="verificarDisponibilidad()">
                                <option value="">Selecciona una hora</option>
                                <?php for($h = 12; $h <= 22; $h++): ?>
                                    <?php for($m = 0; $m < 60; $m += 30): ?>
                                        <?php $hora = sprintf("%02d:%02d", $h, $m); ?>
                                        <option value="<?= $hora ?>"><?= $hora ?></option>
                                    <?php endfor; ?>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Número de Personas *</label>
                            <input type="number" name="numero_personas" class="form-control" 
                                   required min="1" max="8" value="2">
                        </div>
                    </div>
                </div>
                
                <!-- Selección de Mesa -->
                <div class="mt-4">
                    <h5 class="mb-3">🪑 Selecciona tu Mesa</h5>
                    <div class="row">
                        <?php foreach ($mesas as $mesa): ?>
                            <div class="col-md-3 col-sm-6">
                                <div class="mesa-option">
                                    <input type="radio" name="id_mesa" id="mesa<?= $mesa['id_mesa'] ?>" 
                                           value="<?= $mesa['id_mesa'] ?>" required class="d-none">
                                    <label for="mesa<?= $mesa['id_mesa'] ?>" class="w-100 cursor-pointer p-3 rounded" 
                                           style="cursor: pointer;">
                                        <div class="text-center">
                                            <div style="font-size: 2rem;">🪑</div>
                                            <strong>Mesa <?= $mesa['numero_mesa'] ?></strong><br>
                                            <small class="text-muted">Hasta <?= $mesa['capacidad'] ?> personas</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Botón de envío -->
                <div class="text-center mt-4">
                    <button type="submit" name="hacer_reserva" class="btn btn-primary btn-lg">
                        ✅ Confirmar Reserva
                    </button>
                </div>
                
                <div class="alert alert-info mt-3">
                    <strong>📋 Información importante:</strong><br>
                    • Horario de atención: 09:00 - 17:00<br>
                    • Recibirás un código de reserva para consultar tu reserva<br>
                    • Llega 10 minutos antes de tu hora reservada
                </div>
            </form>
        </div>

        <!-- Información Adicional -->
        <div class="info-section">
            <h3 class="text-center mb-4" style="color: var(--accent-color);">
                ℹ️ Información del Restaurante
            </h3>
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-3">📍</div>
                    <h6>Ubicación</h6>
                    <p class="text-muted">Calle Principal Satélite #123<br>Santa Cruz, Bolivia</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">📞</div>
                    <h6>Contacto</h6>
                    <p class="text-muted">Teléfono: (591) 608-54563<br>WhatsApp disponible</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">🕐</div>
                    <h6>Horario</h6>
                    <p class="text-muted">Lunes a Domingo<br>09:00 - 17:00</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h5>🍗 Restaurante Pollo Roky 🐤</h5>
                    <p class="mb-1">📍 Dirección: Calle Principal Satélite #123, Santa Cruz</p>
                    <p class="mb-1">📞 Teléfono: (591) 608-54563</p>
                    <p class="mb-1">🕐 Horario: Lunes a Domingo 09:00 - 17:00</p>
                    <div class="mt-3">
                        <a href="disponibilidad.php" class="btn btn-outline-secondary btn-sm me-2">
                            📅 Ver Disponibilidad
                        </a>
                        <a href="consultar.php" class="btn btn-outline-secondary btn-sm">
                            🔍 Consultar Reserva
                        </a>
                    </div>
                </div>
                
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
                <p class="mb-0">&copy; 2025 Restaurante Pollo Roky 🐤 - Sistema de Reservas</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efecto de selección de mesa
        document.querySelectorAll('.mesa-option label').forEach(label => {
            label.addEventListener('click', function() {
                document.querySelectorAll('.mesa-option label').forEach(l => {
                    l.style.borderColor = '#e0e0e0';
                    l.style.background = 'white';
                });
                this.style.borderColor = 'var(--accent-color)';
                this.style.background = 'rgba(140, 80, 156, 0.1)';
            });
        });

        // Validación de fecha mínima
        const fechaInput = document.querySelector('input[name="fecha"]');
        if (fechaInput) {
            fechaInput.min = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>