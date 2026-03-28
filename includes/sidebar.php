<aside class="dashboard-sidebar">
    <div class="sidebar-logo" style="padding: 1.5rem 2rem; border-bottom: 1px solid #f1f3f4; margin-bottom: 1rem;">
        <a href="dashboard.php" style="text-decoration: none; display: flex; align-items: center; gap: 0.75rem;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="#4285F4"/>
                <path d="M2 17L12 22L22 17" stroke="#4285F4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2 12L12 17L22 12" stroke="#4285F4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span style="font-size: 1.25rem; font-weight: 600; color: #4285F4; letter-spacing: -0.5px;">AdsManager<span style="color: #5f6368; font-weight: 400;">.cloud</span></span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li><a href="dashboard.php" class="<?php echo ($pageTitle ?? '') == 'Dashboard' ? 'active' : ''; ?>"><i data-lucide="layout-dashboard"></i> Visión General</a></li>
            <li><a href="campaigns.php" class="<?php echo ($pageTitle ?? '') == 'Campañas' ? 'active' : ''; ?>"><i data-lucide="bullhorn"></i> Campañas IA</a></li>
            <li><a href="settings.php" class="<?php echo ($pageTitle ?? '') == 'Ajustes' ? 'active' : ''; ?>"><i data-lucide="settings"></i> Ajustes API</a></li>
            <li class="nav-divider"></li>
            <li><a href="logout.php"><i data-lucide="log-out"></i> Cerrar Sesión</a></li>
        </ul>
    </nav>

    <div class="sidebar-footer" style="margin-top: auto; padding: 2rem; border-top: 1px solid #f1f3f4; font-size: 0.75rem; color: #80868b;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <div style="width: 8px; height: 8px; background: #34A853; border-radius: 50%;"></div>
            <span>Servidor Operativo</span>
        </div>
        <div>v1.0.4-beta</div>
    </div>
</aside>
