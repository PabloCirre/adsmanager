document.addEventListener('DOMContentLoaded', () => {
    const scanBtn = document.getElementById('scan-btn');
    const sitemapUrl = document.getElementById('sitemap-url');
    const resultsTable = document.getElementById('results-table');
    const resultsBody = document.getElementById('results-body');

    const mockPages = [
        { url: '/servicios/gestion-ads', intent: 'Conversión', status: 'Sugerida' },
        { url: '/blog/como-optimizar-google-ads', intent: 'Informativo', status: 'Sugerida' },
        { url: '/precios', intent: 'Transaccional', status: 'Prioritaria' },
        { url: '/contacto', intent: 'Lead Generation', status: 'Sugerida' }
    ];

    if (scanBtn) {
        scanBtn.addEventListener('click', () => {
            if (!sitemapUrl.value) {
                alert('Por favor, introduzca una URL');
                return;
            }

            // Simulate loading
            const originalText = scanBtn.innerText;
            scanBtn.innerText = 'Consultando...';
            scanBtn.disabled = true;

            setTimeout(() => {
                scanBtn.innerText = originalText;
                scanBtn.disabled = false;
                resultsTable.style.display = 'block';

                resultsBody.innerHTML = mockPages.map(page => `
                    <tr style="border-bottom: 1px solid #f0f0f0; font-size: 0.85rem;">
                        <td style="padding: 1.25rem 0; color: var(--accent-blue); font-weight: 500;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i data-lucide="link" style="width: 14px;"></i> ${page.url}
                            </div>
                        </td>
                        <td style="padding: 1.25rem 0;">
                            <span class="badge" style="background: #f1f3f4; color: #5f6368; font-weight: 500;">${page.intent}</span>
                        </td>
                        <td style="padding: 1.25rem 0; text-align: right;">
                            <button class="btn btn-outline" style="padding: 0.4rem 1.25rem; font-size: 0.75rem;">
                                Crear Campaña
                            </button>
                        </td>
                    </tr>
                `).join('');

                if (window.lucide) {
                    lucide.createIcons();
                }
            }, 1000);
        });
    }
});


