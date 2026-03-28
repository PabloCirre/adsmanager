<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_auth();

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT client_id FROM account_settings WHERE user_id = ?");
$stmt->execute([$userId]);
$settings = $stmt->fetch();

if (!$settings || empty($settings['client_id'])) {
    die("Error: Configura primero tus credenciales de Client ID en Ajustes.");
}

// In a real scenario, we would use the Google API Client Library
// For now, we simulate the redirect to Google's OAuth2 endpoint
$clientId = $settings['client_id'];
$redirectUri = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/callback.php";
$scope = "https://www.googleapis.com/auth/adwords";
$state = bin2hex(random_bytes(16));

// Store state for security
$_SESSION['oauth2_state'] = $state;

$authUrl = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
    'client_id' => $clientId,
    'redirect_uri' => $redirectUri,
    'response_type' => 'code',
    'scope' => $scope,
    'access_type' => 'offline',
    'prompt' => 'consent',
    'state' => $state
]);

// Redirect the user
header("Location: " . $authUrl);
exit;
?>
