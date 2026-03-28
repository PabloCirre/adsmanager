<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/metrics_service.php';

require_auth();

$userName = $_SESSION['user_name'];
$metrics = new MetricsService($pdo);
$campaigns = $metrics->getUserCampaigns($_SESSION['user_id']);
$summary = $metrics->getSummary($_SESSION['user_id']);

include __DIR__ . '/includes/header.php';
?>

<body class="dashboard-body">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main style="flex: 1; overflow-y: auto;">
        <header style="background: white; border-bottom: 1px solid #e0e0e0; padding: 1rem 3rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10;">
            <h2 style="font-size: 1.1rem; font-weight: 500;">Mis Campañas</h2>
            <div style="display: flex; gap: 1rem;">
                <button style="background: #1a73e8; color: white; border: none; padding: 0.5rem 1.25rem; border-radius: 4px; font-weight: 500; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i data-lucide="plus" style="width: 16px;"></i> Nueva Campaña
                </button>
            </div>
        </header>

        <div style="padding: 2.5rem 3rem;">
            <!-- Filters -->
            <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <div style="position: relative; flex: 1;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 10px; width: 16px; color: #5f6368;"></i>
                    <input type="text" placeholder="Buscar campañas..." style="width: 100%; padding: 8px 8px 8px 40px; border: 1px solid #dadce0; border-radius: 8px; font-size: 0.9rem;">
                </div>
                <select style="padding: 8px 16px; border: 1px solid #dadce0; border-radius: 8px; font-size: 0.9rem; background: white;">
                    <option>Estado: Todos</option>
                    <option>Activas</option>
                    <option>Pausadas</option>
                </select>
                <select style="padding: 8px 16px; border: 1px solid #dadce0; border-radius: 8px; font-size: 0.9rem; background: white;">
                    <option>Últimos 30 días</option>
                    <option>Hoy</option>
                    <option>Este mes</option>
                </select>
            </div>

            <!-- Campaigns Table -->
            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead style="background: #f8f9fa; border-bottom: 2px solid #e0e0e0;">
                        <tr style="text-align: left; color: #5f6368; font-size: 0.75rem; text-transform: uppercase;">
                            <th style="padding: 1rem 1.5rem;">Campaña</th>
                            <th style="padding: 1rem 1.5rem;">Estado</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">Impresiones</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">Clics</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">Gasto</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">Conversiones</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">ROI</th>
                            <th style="padding: 1rem 1.5rem; width: 120px;">Tendencia (7d)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($campaigns as $c): ?>
                            <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='white'">
                                <td style="padding: 1.25rem 1.5rem;">
                                    <div style="font-weight: 500; color: #1a73e8; cursor: pointer;"><?php echo $c['name']; ?></div>
                                    <div style="font-size: 0.75rem; color: #80868b;">ID: 9023-<?php echo $c['id']; ?></div>
                                </td>
                                <td style="padding: 1.25rem 1.5rem;">
                                    <?php if ($c['status'] == 'active'): ?>
                                        <span style="background: #e6f4ea; color: #137333; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">Activa</span>
                                    <?php elseif ($c['status'] == 'processing'): ?>
                                        <span style="background: #fef7e0; color: #b06000; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">Procesando</span>
                                    <?php else: ?>
                                        <span style="background: #f1f3f4; color: #5f6368; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">Pausada</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right;"><?php echo number_format($c['impressions']); ?></td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right;"><?php echo number_format($c['clicks']); ?></td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right; font-weight: 500;">€<?php echo number_format($c['spend'], 2); ?></td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right;"><?php echo $c['conversions']; ?></td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right; font-weight: 600; color: #137333;"><?php echo $c['roi']; ?></td>
                                <td style="padding: 1rem 1.5rem;">
                                    <!-- Sparkline Mock -->
                                    <div style="display: flex; align-items: flex-end; gap: 3px; height: 24px;">
                                        <?php foreach ($c['trend'] as $val): ?>
                                            <div style="flex: 1; background: #1a73e8; opacity: 0.4; height: <?php echo $val; ?>%; border-radius: 1px;"></div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
