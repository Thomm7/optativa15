<header class="page-header">
    <h1>📦 Inventario de Equipos</h1>
    <p>Gestión centralizada de activos deportivos y suministros.</p>
</header>

<div class="stats-grid">
    <div class="stat-card">
        <div><div class="stat-label">Total Activos</div><div class="stat-value"><?php echo count($assets); ?></div></div>
        <div class="stat-icon si-green">📦</div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">En Stock</div><div class="stat-value num-green">
            <?php 
                $totalAvailable = array_sum(array_column($assets, 'available_stock'));
                echo $totalAvailable;
            ?>
        </div></div>
        <div class="stat-icon si-teal">✅</div>
    </div>
</div>

<div class="panel">
    <div class="toolbar">
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Buscar activo..." />
        </div>
        <button class="btn btn-accent" onclick="document.getElementById('modal-articulo').classList.add('open')" style="background: var(--accent); color: #000; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">＋ Nuevo Activo</button>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Artículo</th>
                <th>Categoría</th>
                <th>Stock Total</th>
                <th>Disponible</th>
                <th>Precio/Hora</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assets as $a): ?>
            <tr>
                <td><?php echo htmlspecialchars($a['name']); ?></td>
                <td><span class="badge badge-gray"><?php echo htmlspecialchars($a['category_name']); ?></span></td>
                <td><?php echo $a['total_stock']; ?></td>
                <td class="num-green"><?php echo $a['available_stock']; ?></td>
                <td>$ <?php echo number_format($a['price_per_hour'], 0, ',', '.'); ?></td>
                <td>
                    <?php 
                        $badgeClass = 'badge-green';
                        if($a['status'] == 'Stock Bajo') $badgeClass = 'badge-orange';
                        if($a['status'] == 'Agotado') $badgeClass = 'badge-red';
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $a['status']; ?></span>
                </td>
                <td>
                    <button style="background:none; border:none; cursor:pointer; font-size:16px;">✏️</button>
                    <button style="background:none; border:none; cursor:pointer; font-size:16px;">🗑️</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modal-articulo" onclick="if(event.target===this) this.classList.remove('open')">
  <div class="modal">
    <div class="modal-header">
      <h3>📦 Añadir Artículo</h3>
      <button class="modal-close" onclick="document.getElementById('modal-articulo').classList.remove('open')">✕</button>
    </div>
    <div class="form-group"><label>Nombre del Artículo</label><input type="text" placeholder="Ej: Balón de Fútbol" /></div>
    <div class="form-group"><label>Categoría</label>
      <select><option>Balones</option><option>Raquetas</option><option>Equipamiento</option><option>Indumentaria</option></select>
    </div>
    <div class="grid-2-col">
      <div class="form-group"><label>Stock Total</label><input type="number" placeholder="0" min="0" /></div>
      <div class="form-group"><label>Precio/Hora (S/)</label><input type="number" placeholder="0.00" min="0" step="0.5" /></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('modal-articulo').classList.remove('open')">Cancelar</button>
      <button class="btn btn-accent" onclick="document.getElementById('modal-articulo').classList.remove('open')">Añadir Artículo</button>
    </div>
  </div>
</div>
