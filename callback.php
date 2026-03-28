<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_auth();

$code = $_GET['code'] ?? '';
$state = $_GET['state'] ?? '';
$userId = $_SESSION['user_id'];

// State validation (CSRF protection)
if ($state !== ($_SESSION['oauth2_state'] ?? '')) {
    die("Error: Estado de seguridad inválido. Inténtalo de nuevo.");
}

if ($code) {
    // In a real app: Exchange code for refresh token via HTTP POST to Google
    // For this demo/setup, we simulate the success if a code is present
    
    try {
        $stmt = $pdo->prepare("UPDATE account_settings SET refresh_token = 'MOCK_REFRESH_TOKEN_' || ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?");
        $stmt->execute([bin2hex(random_bytes(8)), $userId]);
        
        // Redirect back to dashboard with success
        header("Location: dashboard.php?connected=1");
        exit;
    } catch (PDOException $e) {
        die("Error al guardar el token: " . $e->getMessage());
    }
} else {
    header("Location: settings.php?error=auth_failed");
    exit;
}
?>
