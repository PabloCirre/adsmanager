<?php
require_once __DIR__ . '/includes/auth.php';
require_auth();
$pageTitle = "VIP Access";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-center" style="background: var(--bg-secondary);">
    <div class="auth-card" style="max-width: 600px; padding: 4rem;">

            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 80px; height: 80px; background: var(--bg-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem; color: var(--accent-blue);">
                    <i data-lucide="award" style="width: 40px; height: 40px;"></i>
                </div>
                
                <h1 style="font-size: 2rem; margin-bottom: 1rem; font-weight: 500;">Solicitud de Acceso VIP</h1>
                <p style="color: var(--text-secondary); margin-bottom: 3.5rem; max-width: 450px;">Potencie sus campañas con herramientas exclusivas de escalado y soporte prioritario 24/7.</p>
                
                <form action="dashboard.php" method="POST" style="width: 100%; text-align: left;">
                    <div style="background: #fffef2; border: 1px solid #f9eb8e; padding: 1.5rem; border-radius: 8px; margin-bottom: 2.5rem; display: flex; gap: 1rem; align-items: flex-start;">
                        <i data-lucide="info" style="color: #e37400; flex-shrink: 0; width: 20px;"></i>
                        <p style="color: #663c00; font-size: 0.85rem; line-height: 1.5;">Esta sección requiere una clave de invitación previamente autorizada por su gestor de cuenta.</p>
                    </div>

                    <input type="text" placeholder="Introduzca su código de invitación" class="input-field" style="text-align: center; font-size: 1.1rem; padding: 1rem; letter-spacing: 0.1em; border-radius: 4px;" required>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Validar Acceso</button>
                </form>

                <div style="margin-top: 3rem;">
                    <a href="index.php" style="color: var(--text-tertiary); text-decoration: none; font-size: 0.9rem;">Volver al inicio</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
