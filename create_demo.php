<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/db.php';

$db_path = __DIR__ . '/includes/adsmanager.db';
echo "<h3>Diagnóstico de Sistema</h3>";
echo "Archivo DB: " . (file_exists($db_path) ? "EXISTE" : "NO EXISTE") . "<br>";
echo "Permisos Carpeta includes: " . (is_writable(__DIR__ . '/includes') ? "ESCRITURA OK" : "ERROR: SIN PERMISOS DE ESCRITURA") . "<br>";

$name = "Usuario Demo";
$email = "demo@adsmanager.cloud";
$password = "demo1234";
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if user already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        echo "<br><b>ESTADO:</b> El usuario demo ya existe en la base de datos.<br>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hash]);
        echo "<br><b>ESTADO:</b> ¡Usuario demo creado con éxito!<br>";
    }
    
    echo "Email: <code>$email</code><br>";
    echo "Pass: <code>$password</code><br>";
    echo "<br><a href='login.php'>Ir al Login</a>";

} catch (Exception $e) {
    echo "<br><b>ERROR:</b> " . $e->getMessage();
}

