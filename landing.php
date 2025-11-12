<!DOCTYPE html>
<?php
// Función para formatear números grandes
function formatNumber($number) {
    if ($number >= 1000000) {
        return number_format($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return number_format($number / 1000, 1) . 'K';
    }
    return number_format($number);
}

// Valores por defecto para carga rápida
$stats = [
    'verified_users' => 0,
    'completed_operations' => 0,
    'total_volume' => 0,
    'avg_rating' => 0
];
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yarok.app - Intercambio P2P de Dólares Seguro</title>
    <meta name="description" content="Plataforma P2P para intercambio seguro de dólares entre usuarios verificados. Comunidad cerrada, calificaciones y entregas directas.">
    <meta name="keywords" content="dólares, P2P, intercambio, criptomonedas, comunidad, trading">

    <!-- Preload recursos críticos -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Critical CSS inline -->
    <style>
        :root {
            --primary-color: #60a5fa;
            --secondary-color: #3b82f6;
            --accent-color: #fbbf24;
            --success-color: #34d399;
            --text-dark: #ffffff;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
            --bg-dark: #0f172a;
            --bg-darker: #020617;
            --bg-light: #1e293b;
            --card-bg: #1e293b;
            --border-color: #475569;
            --footer-bg: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-dark);
            line-height: 1.6;
            margin: 0;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid var(--border-color);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4);
        }

        .navbar {
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            border-bottom: 1px solid var(--border-color);
        }

        .footer {
            background: var(--footer-bg);
            color: var(--text-light);
            padding: 3rem 0 1rem;
            border-top: 1px solid var(--border-color);
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1.1rem; }
        }
    </style>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yarok.app - Intercambio P2P de Dólares Seguro</title>
    <meta name="description" content="Plataforma P2P para intercambio seguro de dólares entre usuarios verificados. Comunidad cerrada, calificaciones y entregas directas.">
    <meta name="keywords" content="dólares, P2P, intercambio, criptomonedas, comunidad, trading">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #60a5fa;
            --secondary-color: #3b82f6;
            --accent-color: #fbbf24;
            --success-color: #34d399;
            --text-dark: #ffffff;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
            --bg-dark: #0f172a;
            --bg-darker: #020617;
            --bg-light: #1e293b;
            --card-bg: #1e293b;
            --border-color: #475569;
            --footer-bg: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-dark);
            line-height: 1.6;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.05"/><circle cx="50" cy="50" r="1" fill="white" opacity="0.03"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid var(--border-color);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            color: white;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .feature-description {
            color: var(--text-light);
            margin-bottom: 0;
        }

        .how-it-works-step {
            text-align: center;
            padding: 2rem;
            background: var(--bg-light);
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .step-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--accent-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
        }

        .step-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .community-stats {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
            color: white;
            padding: 3rem 0;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .cta-section {
            background: var(--bg-darker);
            padding: 4rem 0;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .cta-subtitle {
            font-size: 1.25rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4);
        }

        .security-badge {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .security-icon {
            color: var(--success-color);
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .security-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .security-description {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .navbar {
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            border-bottom: 1px solid var(--border-color);
        }

        .footer {
            background: var(--footer-bg);
            color: var(--text-light);
            padding: 3rem 0 1rem;
            border-top: 1px solid var(--border-color);
        }

        .footer-links {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links:hover {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .cta-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-exchange-alt me-2"></i>
                Yarok.app
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Características</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">Cómo Funciona</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#security">Seguridad</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary-custom ms-3" href="./public/login.php">Iniciar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Intercambio P2P de Dólares <span class="text-warning">Seguro</span>
                        </h1>
                        <p class="hero-subtitle">
                            Conecta con usuarios verificados de tu comunidad para comprar y vender dólares de manera segura.
                            Sin intermediarios, con calificaciones y entregas directas.
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="./public/register.php" class="btn btn-light btn-lg px-4">
                                <i class="fas fa-user-plus me-2"></i>
                                Únete a la Comunidad
                            </a>
                            <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">
                                <i class="fas fa-play me-2"></i>
                                Ver Cómo Funciona
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80"
                             alt="Apretón de manos sobre laptop con app fintech - cooperación y confianza digital"
                             class="img-fluid rounded-3 shadow-lg lazy"
                             style="max-height: 400px; object-fit: cover;"
                             loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">¿Por qué elegir <span class="text-primary">Yarok.app</span>?</h2>
                    <p class="lead" style="color: var(--text-light);">Una plataforma diseñada para la comunidad, con foco en la seguridad y la confianza</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Comunidad Verificada</h3>
                        <p class="feature-description">
                            Solo usuarios verificados mediante invitación pueden participar.
                            Conoce a personas de confianza de tu red.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="feature-title">Sistema de Reputación</h3>
                        <p class="feature-description">
                            Calificaciones y comentarios después de cada operación.
                            Construye tu reputación con transacciones exitosas.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="feature-title">Entregas Directas</h3>
                        <p class="feature-description">
                            Coordinación directa entre comprador y vendedor.
                            Acuerdos personalizados de lugar y horario.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">App Móvil PWA</h3>
                        <p class="feature-description">
                            Progressive Web App instalable en móviles y desktop. Sin necesidad de App Store.
                            Accede desde cualquier dispositivo con navegador moderno.
                        </p>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>
                                Disponible para iOS, Android y Desktop
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3 class="feature-title">Comisiones Bajísimas</h3>
                        <p class="feature-description">
                            Solo 0.15% por cada lado de la operación.
                            Costos transparentes y justos.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="feature-title">Disponibilidad 24/7</h3>
                        <p class="feature-description">
                            Publica ofertas cuando necesites.
                            La comunidad está siempre activa.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3"><span class="text-primary">¿Cómo Funciona?</span></h2>
                    <p class="lead" style="color: var(--primary-color);">Cuatro pasos simples para tu primera operación</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="how-it-works-step">
                        <div class="step-number">1</div>
                        <h3 class="step-title">Regístrate</h3>
                        <p style="color: var(--text-light); margin-bottom: 0;">
                            Recibe una invitación de un miembro existente y completa tu verificación de identidad.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="how-it-works-step">
                        <div class="step-number">2</div>
                        <h3 class="step-title">Publica o Busca</h3>
                        <p style="color: var(--text-light); margin-bottom: 0;">
                            Crea una oferta de compra/venta o encuentra ofertas activas de otros usuarios.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="how-it-works-step">
                        <div class="step-number">3</div>
                        <h3 class="step-title">Coordina la Entrega</h3>
                        <p style="color: var(--text-light); margin-bottom: 0;">
                            Acuerda el lugar y horario de encuentro directamente con el otro usuario.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="how-it-works-step">
                        <div class="step-number">4</div>
                        <h3 class="step-title">Califica</h3>
                        <p style="color: var(--text-light); margin-bottom: 0;">
                            Después de completar la operación, califica al otro usuario para mantener la confianza.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Stats -->
    <section class="community-stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number"><?php echo formatNumber($stats['verified_users']); ?>+</div>
                    <div class="stat-label">Usuarios Verificados</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number"><?php echo formatNumber($stats['completed_operations']); ?>+</div>
                    <div class="stat-label">Operaciones Completadas</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number">$<?php echo formatNumber($stats['total_volume']); ?>+</div>
                    <div class="stat-label">Volumen Intercambiado</div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-number"><?php echo $stats['avg_rating']; ?>★</div>
                    <div class="stat-label">Calificación Promedio</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Security Section -->
    <section id="security" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">Seguridad y <span class="text-primary">Confianza</span></h2>
                    <p class="lead" style="color: var(--text-light);">Múltiples capas de protección para tus operaciones</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4 class="security-title">Verificación de Identidad</h4>
                        <p class="security-description">
                            Todos los usuarios pasan por un proceso de verificación riguroso antes de poder operar.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h4 class="security-title">Sistema de Invitaciones</h4>
                        <p class="security-description">
                            Solo personas invitadas por miembros existentes pueden unirse, creando una red de confianza.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4 class="security-title">Chat Seguro</h4>
                        <p class="security-description">
                            Comunicación integrada para coordinar entregas de manera segura dentro de la plataforma.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <h4 class="security-title">Sistema de Disputas</h4>
                        <p class="security-description">
                            Moderadores especializados resuelven conflictos de manera justa y transparente.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h4 class="security-title">Historial Completo</h4>
                        <p class="security-description">
                            Registro detallado de todas las operaciones para seguimiento y resolución de problemas.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="security-badge">
                        <div class="security-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="security-title">Encriptación SSL</h4>
                        <p class="security-description">
                            Toda la comunicación está protegida con certificados SSL de última generación.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">¿Listo para comenzar?</h2>
            <p class="cta-subtitle">
                Únete a la comunidad de usuarios verificados y comienza a intercambiar dólares de manera segura y confiable.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="./public/register.php" class="btn btn-primary-custom btn-lg">
                    <i class="fas fa-rocket me-2"></i>
                    Comenzar Ahora
                </a>
                <a href="./public/login.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Ya tengo cuenta
                </a>
            </div>
            <p class="mt-4 small" style="color: white;">
                ¿Necesitas una invitación? Contacta a un miembro existente de la comunidad.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-3">
                        <i class="fas fa-exchange-alt me-2"></i>
                        Yarok.app
                    </h5>
                    <p style="color: white; margin-bottom: 1rem;">
                        La plataforma P2P más segura para intercambio de dólares entre usuarios verificados de la comunidad.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-muted">
                            <i class="fab fa-twitter fa-lg"></i>
                        </a>
                        <a href="#" class="text-muted">
                            <i class="fab fa-telegram fa-lg"></i>
                        </a>
                        <a href="#" class="text-muted">
                            <i class="fab fa-discord fa-lg"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="text-white mb-3">Plataforma</h6>
                    <ul class="list-unstyled">
                        <li><a href="#features" class="footer-links">Características</a></li>
                        <li><a href="#how-it-works" class="footer-links">Cómo Funciona</a></li>
                        <li><a href="#security" class="footer-links">Seguridad</a></li>
                        <li><a href="terminos.php" class="footer-links">Términos</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="text-white mb-3">Soporte</h6>
                    <ul class="list-unstyled">
                        <li><a href="centro_ayuda.php" class="footer-links">Centro de Ayuda</a></li>
                        <li><a href="contacto.php" class="footer-links">Contacto</a></li>
                        <li><a href="reportar_problema.php" class="footer-links">Reportar Problema</a></li>
                        <li><a href="./public/comunidad.php" class="footer-links">Comunidad</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6 class="text-white mb-3">Legal</h6>
                    <p style="color: white;" class="small mb-2">
                        Yarok.app actúa únicamente como intermediario tecnológico.
                        No somos una casa de cambio y no garantizamos las transacciones.
                    </p>
                    <p style="color: white;" class="small">
                        Todas las operaciones se realizan bajo responsabilidad de los usuarios.
                    </p>
                </div>
            </div>
            <hr class="my-4" style="border-color: #374151;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted small mb-0">
                        © 2024 Yarok.app. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-0">
                        Hecho con <i class="fas fa-heart text-danger"></i> para la comunidad
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Smooth scrolling for navigation -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255,255,255,0.98)';
            } else {
                navbar.style.background = 'rgba(255,255,255,0.95)';
            }
        });

        // Cargar estadísticas de forma asíncrona
        document.addEventListener('DOMContentLoaded', function() {
            fetch('./api/community_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const statNumbers = document.querySelectorAll('.stat-number');
                        statNumbers[0].textContent = formatNumber(data.verified_users) + '+';
                        statNumbers[1].textContent = formatNumber(data.completed_operations) + '+';
                        statNumbers[2].textContent = '$' + formatNumber(data.total_volume) + '+';
                        statNumbers[3].textContent = data.avg_rating + '★';
                    }
                })
                .catch(error => {
                    console.log('Error cargando estadísticas:', error);
                });
        });

        function formatNumber(number) {
            if (number >= 1000000) {
                return (number / 1000000).toFixed(1) + 'M';
            } else if (number >= 1000) {
                return (number / 1000).toFixed(1) + 'K';
            }
            return number.toString();
        }
    </script>
</body>
</html>