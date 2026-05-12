<header class="page-header">
    <h1>🎫 Sistema de Tickets</h1>
    <p>Seguimiento de incidencias, mantenimiento y soporte.</p>
</header>

<div class="panel">
    <div class="toolbar">
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Buscar ticket..." />
        </div>
        <button class="btn btn-accent" onclick="document.getElementById('modal-ticket').classList.add('open')" style="background: var(--accent); color: #000; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">＋ Crear Ticket</button>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Asunto</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Activo Relacionado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $t): ?>
            <tr class="ticket-row">
                <td>#<?php echo $t['id']; ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($t['title']); ?></strong>
                    <div style="font-size: 11px; color: var(--text2);"><?php echo htmlspecialchars(substr($t['description'], 0, 50)) . '...'; ?></div>
                </td>
                <td>
                    <?php 
                        $prioClass = 'badge-gray';
                        if($t['priority'] == 'Alta') $prioClass = 'badge-orange';
                        if($t['priority'] == 'Crítica') $prioClass = 'badge-red';
                    ?>
                    <span class="badge <?php echo $prioClass; ?>"><?php echo $t['priority']; ?></span>
                </td>
                <td>
                    <?php 
                        $statusClass = 'badge-blue';
                        if($t['status'] == 'Resuelto') $statusClass = 'badge-green';
                        if($t['status'] == 'Abierto') $statusClass = 'badge-purple';
                    ?>
                    <span class="badge <?php echo $statusClass; ?>"><?php echo $t['status']; ?></span>
                </td>
                <td><?php echo htmlspecialchars($t['asset_name'] ?? 'N/A'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($t['created_at'])); ?></td>
                <td>
                    <select onchange="console.log('Cambiar estado')" style="background: var(--bg3); color: var(--text); border: 1px solid var(--border); border-radius: 4px; padding: 2px 5px; font-size: 12px;">
                        <option>Cambiar Estado</option>
                        <option>En Proceso</option>
                        <option>Resuelto</option>
                        <option>Cerrado</option>
                    </select>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($tickets)): ?>
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text2);">No hay tickets registrados.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modal-ticket" onclick="if(event.target===this) this.classList.remove('open')">
  <div class="modal">
    <div class="modal-header">
      <h3>🎫 Nuevo Ticket</h3>
      <button class="modal-close" onclick="document.getElementById('modal-ticket').classList.remove('open')">✕</button>
    </div>
    <div class="form-group"><label>Título</label><input type="text" placeholder="Describe el problema brevemente" /></div>
    <div class="grid-2-col">
      <div class="form-group"><label>Tipo</label><select><option>Mantenimiento</option><option>Compra</option><option>Reparación</option><option>Problema</option></select></div>
      <div class="form-group"><label>Prioridad</label><select><option>Baja</option><option>Media</option><option>Alta</option><option>Urgente</option></select></div>
    </div>
    <div class="form-group"><label>Equipo afectado</label><input type="text" placeholder="Ej: Balón de Fútbol" /></div>
    <div class="form-group"><label>Descripción</label><textarea placeholder="Detalle el problema o solicitud..."></textarea></div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('modal-ticket').classList.remove('open')">Cancelar</button>
      <button class="btn btn-accent" onclick="document.getElementById('modal-ticket').classList.remove('open')">Crear Ticket</button>
    </div>
  </div>
</div>
