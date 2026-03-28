<?php 
$pageTitle = "Inicio";
require_once __DIR__ . '/includes/header.php'; 
?>
<div class="page-center">
    <div class="badge" style="margin-bottom: 2rem;">La inteligencia artificial aplicada al marketing</div>

        <h1>Escale sus campañas con<br>precisión matemática.</h1>
        <p class="lead">AdsManager.cloud centraliza la gestión de sus anuncios, utilizando algoritmos avanzados para optimizar el ROI en tiempo real. Máximo impacto, mínima configuración.</p>

        <div style="display: flex; gap: 1.5rem;">
            <a href="login.php" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1rem;">Empiece Hoy</a>
        </div>


        <div style="margin-top: 8rem; width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem; border-top: var(--border); padding-top: 5rem;">
            <div>
                <dt style="font-weight: 600; font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-primary);">Totalmente Autónomo</dt>
                <dd style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Nuestra IA monitoriza sus campañas 24/7, realizando ajustes preventivos para evitar el desperdicio de presupuesto.</dd>
            </div>
            <div>
                <dt style="font-weight: 600; font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-primary);">Sitemap Scanner</dt>
                <dd style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Analice cualquier URL o Sitemap para generar estructuras de campaña completas en segundos, extrayendo las keywords con mayor potencial de conversión.</dd>
            </div>

            <div>
                <dt style="font-weight: 600; font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-primary);">Creativos Dinámicos</dt>
                <dd style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Generación automática de variantes de anuncios basadas en el rendimiento histórico de su sector.</dd>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

