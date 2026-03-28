<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - AdsManager" : "AdsManager.cloud - Google Ads Management"; ?></title>
    <meta name="description" content="Rediseño profesional inspirado en Google Ads. Gestión avanzada de campañas y auditoría de sitemaps.">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/main.css">

</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">
        <div class="logo-icon">
            <i data-lucide="zap"></i>
        </div>
        <div class="logo-text">
            AdsManager<span class="dot">.</span>cloud
        </div>
    </a>

    <div class="nav-links">
        <a href="index.php">Inicio</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <div style="display: flex; align-items: center; gap: 1rem; margin-left: 1rem; padding-left: 1rem; border-left: 1px solid #eee;">
                <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.8rem;">Salir</a>
            </div>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Login</a>
        <?php endif; ?>
    </div>

</nav>
