<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_auth();

$pageTitle = "Ajustes";
$userId = $_SESSION['user_id'];
$success = false;
$error = "";

// Load current settings
$stmt = $pdo->prepare("SELECT * FROM account_settings WHERE user_id = ?");
$stmt->execute([$userId]);
$settings = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $devToken = $_POST['developer_token'] ?? '';
    $clientId = $_POST['client_id'] ?? '';
    $clientSecret = $_POST['client_secret'] ?? '';
    $customerId = $_POST['customer_id'] ?? '';

    try {
        if ($settings) {
            $stmt = $pdo->prepare("UPDATE account_settings SET developer_token = ?, client_id = ?, client_secret = ?, customer_id = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?");
            $stmt->execute([$devToken, $clientId, $clientSecret, $customerId, $userId]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO account_settings (user_id, developer_token, client_id, client_secret, customer_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $devToken, $clientId, $clientSecret, $customerId]);
        }
        $success = true;
        $settings = ['developer_token' => $devToken, 'client_id' => $clientId, 'client_secret' => $clientSecret, 'customer_id' => $customerId];
    } catch (PDOException $e) {
        $error = "Error al guardar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajustes API - AdsManager.cloud</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="dashboard-body">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main style="flex: 1; overflow-y: auto;">
        <header style="background: white; border-bottom: 1px solid #e0e0e0; padding: 1rem 3rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10;">
            <h2 style="font-size: 1.1rem; font-weight: 500;">Configuración de Google Ads API</h2>
        </header>

        <div style="padding: 2.5rem 3rem; max-width: 800px;">
            <?php if ($success): ?>
                <div style="background: #e6f4ea; color: #137333; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #ceead6;">
                    ¡Ajustes guardados correctamente! Ya puedes proceder a conectar con Google.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="background: #fce8e6; color: #c5221f; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #fad2cf;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 2rem; margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; font-weight: 500; margin-bottom: 1.5rem;">Paso 1: Credenciales de Desarrollador</h3>
                <p style="color: #5f6368; font-size: 0.9rem; margin-bottom: 1.5rem;">Introduce las credenciales obtenidas en Google Cloud Console y el panel de Google Ads.</p>
                
                <form method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #202124; margin-bottom: 0.5rem;">Developer Token</label>
                        <input type="password" name="developer_token" value="<?php echo htmlspecialchars($settings['developer_token'] ?? ''); ?>" placeholder="Ej: ABC123XYZ..." style="width: 100%; padding: 10px; border: 1px solid #dadce0; border-radius: 6px; font-family: monospace;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #202124; margin-bottom: 0.5rem;">Client ID</label>
                            <input type="text" name="client_id" value="<?php echo htmlspecialchars($settings['client_id'] ?? ''); ?>" placeholder="9023...-xyz.apps.googleusercontent.com" style="width: 100%; padding: 10px; border: 1px solid #dadce0; border-radius: 6px;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #202124; margin-bottom: 0.5rem;">Client Secret</label>
                            <input type="password" name="client_secret" value="<?php echo htmlspecialchars($settings['client_secret'] ?? ''); ?>" placeholder="GOCSPX-..." style="width: 100%; padding: 10px; border: 1px solid #dadce0; border-radius: 6px;">
                        </div>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #202124; margin-bottom: 0.5rem;">Customer ID (Tu cuenta de Google Ads)</label>
                        <input type="text" name="customer_id" value="<?php echo htmlspecialchars($settings['customer_id'] ?? ''); ?>" placeholder="Ej: 123-456-7890" style="width: 100%; padding: 10px; border: 1px solid #dadce0; border-radius: 6px;">
                    </div>
                    
                    <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
                        <button type="submit" style="background: #1a73e8; color: white; border: none; padding: 0.65rem 1.5rem; border-radius: 6px; font-weight: 500; cursor: pointer;">Guardar Configuración</button>
                    </div>
                </form>
            </div>

            <div style="background: #f8f9fa; border: 1px dashed #dadce0; border-radius: 12px; padding: 2rem;">
                <h3 style="font-size: 1.25rem; font-weight: 500; margin-bottom: 1rem;">Paso 2: Autorización de Cuenta</h3>
                <p style="color: #5f6368; font-size: 0.9rem; margin-bottom: 1.5rem;">Una vez guardadas las credenciales, vincula tu cuenta real de Google Ads para permitir que la IA analice y optimice tus campañas.</p>
                
                <button onclick="window.location.href='google_auth.php'" 
                        <?php echo empty($settings['client_id']) ? 'disabled' : ''; ?>
                        style="background: white; border: 1px solid #dadce0; padding: 0.75rem 1.5rem; border-radius: 6px; display: flex; align-items: center; gap: 0.75rem; cursor: <?php echo empty($settings['client_id']) ? 'not-allowed' : 'pointer'; ?>; filter: <?php echo empty($settings['client_id']) ? 'grayscale(1)' : 'none'; ?>;">
                    <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" style="width: 20px;">
                    <span style="font-weight: 500; color: #3c4043;">Conectar con Google Ads</span>
                </button>
                <?php if (empty($settings['client_id'])): ?>
                    <p style="margin-top: 1rem; font-size: 0.8rem; color: #d93025; display: flex; align-items: center; gap: 0.4rem;">
                        <i data-lucide="info" style="width: 14px;"></i> Primero debes completar el Paso 1.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
