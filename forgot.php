<?php 
require_once __DIR__ . '/includes/auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    // real implementation would send an email with a token
    $message = "Si el correo está registrado, recibirá instrucciones para restablecer su contraseña en unos minutos.";
}

$pageTitle = "Recuperar Contraseña";
require_once __DIR__ . '/includes/header.php'; 
?>
<div class="page-center" style="background: var(--bg-secondary);">
    <div class="auth-card" style="text-align: center;">
        <div class="logo" style="margin-bottom: 3rem; font-size: 1.5rem; color: var(--accent-blue);">
            ADSMANAGER<span style="color: var(--text-tertiary); font-weight: 300;">.cloud</span>
        </div>
        
        <h2 style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1rem;">¿Ha olvidado su contraseña?</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2.5rem;">Introduzca su correo electrónico para restablecerla</p>
        
        <?php if ($message): ?>
            <div style="background: #e8f0fe; border: 1px solid #c2e0ff; color: #1a73e8; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem; line-height: 1.5;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="forgot.php" method="POST" style="text-align: left;">
            <div style="margin-bottom: 2.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Correo electrónico</label>
                <input type="email" name="email" class="input-field" placeholder="nombre@empresa.com" required style="margin-bottom: 0;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;">Enviar Enlace</button>
        </form>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="login.php" style="color: var(--accent-blue); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Volver al Inicio de Sesión</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
