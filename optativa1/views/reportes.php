<header class="page-header">
    <h1>📊 Reportes y Estadísticas</h1>
    <p>Resumen general del estado del inventario y operación.</p>
</header>

<div class="report-grid">
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">Estado de Tickets</div>
        </div>
        <div style="padding: 20px 0;">
            <?php foreach ($ticketStats as $stat): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; align-items: center;">
                    <span style="font-size: 14px;"><?php echo $stat['status']; ?></span>
                    <div style="flex: 1; height: 8px; background: var(--bg3); margin: 0 15px; border-radius: 4px; overflow: hidden;">
                        <div style="width: <?php echo ($stat['count'] * 10); ?>%; height: 100%; background: var(--accent);"></div>
                    </div>
                    <span style="font-weight: 700;"><?php echo $stat['count']; ?></span>
                </div>
            <?php endforeach; ?>
            <?php if (empty($ticketStats)): ?>
                <p style="color: var(--text2); text-align: center;">No hay datos de tickets disponibles.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">Resumen de Inventario</div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
            <div style="background: var(--bg2); padding: 20px; border-radius: 12px; text-align: center; border: 1px solid var(--border);">
                <div style="font-size: 12px; color: var(--text2); margin-bottom: 5px;">Total Activos</div>
                <div style="font-size: 24px; font-weight: 700;"><?php echo $totalAssets; ?></div>
            </div>
            <div style="background: var(--bg2); padding: 20px; border-radius: 12px; text-align: center; border: 1px solid var(--border);">
                <div style="font-size: 12px; color: var(--text2); margin-bottom: 5px;">Mantenimiento</div>
                <div style="font-size: 24px; font-weight: 700; color: var(--warn);">0</div>
            </div>
        </div>
    </div>
</div>
