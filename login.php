<?php 
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (user_login($email, $password)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "El correo electrónico o la contraseña son incorrectos.";
    }
}

$pageTitle = "Login";
require_once __DIR__ . '/includes/header.php'; 
?>
<div class="page-center" style="background: var(--bg-secondary);">
    <div class="auth-card" style="text-align: center;">
        <div class="logo" style="margin-bottom: 3rem; font-size: 1.5rem; color: var(--accent-blue);">
            ADSMANAGER<span style="color: var(--text-tertiary); font-weight: 300;">.cloud</span>
        </div>
        
        <h2 style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1rem;">Iniciar sesión</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2.5rem;">Continúe hacia AdsManager</p>
        
        <?php if ($error): ?>
            <div style="background: #fdf2f2; border: 1px solid #f9d6d6; color: #a11e1e; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" style="text-align: left;">
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Correo electrónico</label>
                <input type="email" name="email" class="input-field" placeholder="nombre@empresa.com" required style="margin-bottom: 0;">
            </div>
            <div style="margin-bottom: 2.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Contraseña</label>
                <input type="password" name="password" class="input-field" placeholder="••••••••" required style="margin-bottom: 0;">
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                <a href="forgot.php" style="color: var(--accent-blue); text-decoration: none; font-size: 0.9rem; font-weight: 500;">¿Olvidó su contraseña?</a>
                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 2rem;">Siguiente</button>
            </div>
        </form>
        
        <div style="border-top: var(--border); padding-top: 2rem; display: flex; justify-content: space-between;">
            <a href="register.php" style="color: var(--text-tertiary); text-decoration: none; font-size: 0.85rem;">Crear cuenta</a>
            <span style="color: var(--text-tertiary); font-size: 0.85rem;">Ayuda</span>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
