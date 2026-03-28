<?php 
require_once __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $result = user_register($name, $email, $password);
        if ($result === true) {
            $success = "Registro completado con éxito. Ya puede iniciar sesión.";
        } else {
            $error = $result;
        }
    }
}

$pageTitle = "Registro";
require_once __DIR__ . '/includes/header.php'; 
?>
<div class="page-center" style="background: var(--bg-secondary);">
    <div class="auth-card" style="text-align: center;">
        <div class="logo" style="margin-bottom: 3rem; font-size: 1.5rem; color: var(--accent-blue);">
            ADSMANAGER<span style="color: var(--text-tertiary); font-weight: 300;">.cloud</span>
        </div>
        
        <h2 style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1rem;">Cree su cuenta</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2.5rem;">Empiece a optimizar sus campañas hoy mismo</p>
        
        <?php if ($error): ?>
            <div style="background: #fdf2f2; border: 1px solid #f9d6d6; color: #a11e1e; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: #f2fdf2; border: 1px solid #d6f9d6; color: #1ea11e; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
                <?php echo $success; ?>
                <div style="margin-top: 0.5rem;"><a href="login.php" style="color: inherit; font-weight: 600;">Ir al Login</a></div>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" style="text-align: left;">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Nombre completo</label>
                <input type="text" name="name" class="input-field" placeholder="Su nombre" required style="margin-bottom: 0;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Correo electrónico</label>
                <input type="email" name="email" class="input-field" placeholder="nombre@empresa.com" required style="margin-bottom: 0;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-primary);">Contraseña</label>
                <input type="password" name="password" class="input-field" placeholder="Sólida y segura" required style="margin-bottom: 0;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;">Crear Cuenta</button>
        </form>
        
        <div style="border-top: var(--border); padding-top: 2rem; margin-top: 2rem; text-align: center;">
            <p style="color: var(--text-tertiary); font-size: 0.85rem;">¿Ya tiene cuenta? <a href="login.php" style="color: var(--accent-blue); text-decoration: none; font-weight: 500;">Inicie sesión</a></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
