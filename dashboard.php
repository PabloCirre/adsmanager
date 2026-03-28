<?php 
require_once __DIR__ . '/includes/auth.php';
require_auth();
$pageTitle = "Dashboard";
// Extra check for user data
$userName = $_SESSION['user_name'] ?? 'Usuario';

// Check connection status
require_once __DIR__ . '/includes/db.php';
$stmt = $pdo->prepare("SELECT refresh_token FROM account_settings WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$account = $stmt->fetch();
$isConnected = ($account && !empty($account['refresh_token']));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AdsManager.cloud</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="dashboard-body">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Main Content -->
    <main style="flex: 1; overflow-y: auto; padding: 0;">
        <!-- Header bar -->
        <header style="background: white; border-bottom: 1px solid #e0e0e0; padding: 1rem 3rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <h2 style="font-size: 1.1rem; font-weight: 500; color: #202124;">Dashboard</h2>
                <div style="height: 20px; width: 1px; background: #ddd;"></div>
                <span style="font-size: 0.85rem; color: #5f6368;">ID de Cuenta: 458-129-XX01</span>
            </div>
            
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; background: #e6f4ea; color: #137333; padding: 0.35rem 0.75rem; border-radius: 40px; font-size: 0.8rem; font-weight: 500; border: 1px solid #ceead6;">
                    <i data-lucide="shield-check" style="width: 14px;"></i> API Verificada
                </div>
                <i data-lucide="bell" style="color: #5f6368; cursor: pointer; width: 20px;"></i>
                <div style="width: 32px; height: 32px; background: #1a73e8; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.8rem;">
                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                </div>
            </div>
        </header>

        <div style="padding: 2.5rem 3rem;">
            <div style="margin-bottom: 2rem;">
                <h1 style="font-size: 1.5rem; color: #202124; font-weight: 400; margin-bottom: 0.25rem;">Bienvenido de nuevo, <?php echo htmlspecialchars($userName); ?></h1>
                <p style="color: #5f6368; font-size: 0.9rem;">El algoritmo optimizó 12 ofertas en las últimas 4 horas.</p>
            </div>

            <?php if (!$isConnected): ?>
                <div style="background: #fff8e1; border: 1px solid #ffe082; border-radius: 8px; padding: 1.25rem; display: flex; align-items: center; justify-content: space-between; margin-bottom: 2.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="background: #fbbf24; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="alert-triangle"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #856404; font-size: 0.95rem;">Cuenta de Google Ads no vinculada</div>
                            <p style="font-size: 0.85rem; color: #856404; margin-top: 2px;">Para activar el algoritmo de IA, debes vincular tu cuenta de Google Ads.</p>
                        </div>
                    </div>
                    <a href="settings.php" style="background: #1a73e8; color: white; text-decoration: none; padding: 0.5rem 1.25rem; border-radius: 6px; font-weight: 500; font-size: 0.85rem;">Conectar Ahora</a>
                </div>
            <?php else: ?>
                <div style="background: #e6f4ea; border: 1px solid #ceead6; border-radius: 8px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 2.5rem;">
                    <div style="background: #34a853; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: #137333; font-size: 0.95rem;">Conexión Activa</div>
                        <p style="font-size: 0.85rem; color: #137333; margin-top: 2px;">AdsManager está sincronizado con tu cuenta ID: 458-129-XX01.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
                <div class="stat-card">
                    <div style="color: #5f6368; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.75rem;">ROI Estimado</div>
                    <div style="font-size: 1.75rem; font-weight: 500; color: #1e8e3e;">642%</div>
                    <div style="font-size: 0.8rem; color: #1e8e3e; margin-top: 0.5rem;">↑ 14.2% esta semana</div>
                </div>
                <div class="stat-card">
                    <div style="color: #5f6368; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.75rem;">Inversión Hoy</div>
                    <div style="font-size: 1.75rem; font-weight: 500; color: #202124;">€245.10</div>
                    <div style="font-size: 0.8rem; color: #5f6368; margin-top: 0.5rem;">Dentro del límite presupuestario</div>
                </div>
                <div class="stat-card">
                    <div style="color: #5f6368; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.75rem;">CTR IA</div>
                    <div style="font-size: 1.75rem; font-weight: 500; color: #202124;">8.42%</div>
                    <div style="font-size: 0.8rem; color: #1a73e8; margin-top: 0.5rem;">Nivel: Excelente</div>
                </div>
                <div class="stat-card">
                    <div style="color: #5f6368; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-bottom: 0.75rem;">Sitemaps Escaneados</div>
                    <div style="font-size: 1.75rem; font-weight: 500; color: #202124;">05</div>
                    <div style="font-size: 0.8rem; color: #5f6368; margin-top: 0.5rem;">24 URLs analizadas hoy</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                <!-- Chart Area -->
                <section style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="font-size: 1.1rem; font-weight: 500;">Tendencia de Conversiones</h3>
                        <select style="border: 1px solid #ddd; border-radius: 4px; padding: 4px 8px; font-size: 0.85rem;">
                            <Últimos 7 días>Últimos 7 días</option>
                        </select>
                    </div>
                    <!-- Mock Chart with CSS Grid/Flex -->
                    <div style="height: 200px; display: flex; align-items: flex-end; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                        <div style="flex: 1; background: #e8f0fe; height: 40%; border-radius: 4px 4px 0 0;" title="Lunes: 12"></div>
                        <div style="flex: 1; background: #e8f0fe; height: 65%; border-radius: 4px 4px 0 0;" title="Martes: 24"></div>
                        <div style="flex: 1; background: #e8f0fe; height: 50%; border-radius: 4px 4px 0 0;" title="Miércoles: 18"></div>
                        <div style="flex: 1; background: #e8f0fe; height: 85%; border-radius: 4px 4px 0 0;" title="Jueves: 32"></div>
                        <div style="flex: 1; background: #1a73e8; height: 100%; border-radius: 4px 4px 0 0;" title="Viernes: 45"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: #80868b; margin-top: 0.5rem;">
                        <span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span>
                    </div>
                </section>

                <!-- Recommendations -->
                <section>
                    <h3 style="font-size: 1.1rem; font-weight: 500; margin-bottom: 1.5rem;">Recomendaciones IA</h3>
                    <div class="recommendation-card">
                        <div style="color: #1967d2; font-weight: 600; font-size: 0.85rem; margin-bottom: 0.5rem;">Optimización de Puja</div>
                        <p style="font-size: 0.85rem; color: #5f6368; line-height: 1.4;">Se detectó alta conversión en 'Zapatos' de 18:00 a 21:00. ¿Incrementar puja un 10%?</p>
                        <button style="margin-top: 0.75rem; background: none; border: 1px solid #1a73e8; color: #1a73e8; padding: 4px 12px; border-radius: 4px; cursor: pointer; font-size: 0.75rem;">Aplicar Ahora</button>
                    </div>
                    <div class="recommendation-card" style="border-left-color: #34A853;">
                        <div style="color: #137333; font-weight: 600; font-size: 0.85rem; margin-bottom: 0.5rem;">Nuevo Canal Sugerido</div>
                        <p style="font-size: 0.85rem; color: #5f6368; line-height: 1.4;">El Sitemap indica nuevo contenido sobre 'Outlets'. Generar campaña automática.</p>
                        <button style="margin-top: 0.75rem; background: none; border: 1px solid #34A853; color: #137333; padding: 4px 12px; border-radius: 4px; cursor: pointer; font-size: 0.75rem;">Analizar URL</button>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

