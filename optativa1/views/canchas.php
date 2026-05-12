<div class="content-view active" id="view-canchas">
      <header class="page-header-row">
        <div class="page-header" style="margin-bottom:0">
          <h1>📅 Calendario de Canchas</h1>
          <p>Gestiona las reservas y disponibilidad de todas las canchas deportivas</p>
        </div>
        <button class="btn btn-accent" onclick="document.getElementById('modal-reserva').classList.add('open')">＋ Nueva Reserva</button>
      </header>
      <div style="margin:24px 0 0"></div>

      <div class="stats-grid">
        <div class="stat-card">
          <div><div class="stat-label">Reservas Hoy</div><div class="stat-value">24</div></div>
          <div class="stat-icon si-green">📅</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-label">Canchas Activas</div><div class="stat-value">4</div></div>
          <div class="stat-icon si-teal">📍</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-label">Horas Ocupadas</div><div class="stat-value">18h</div></div>
          <div class="stat-icon si-blue">🕐</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-label">Clientes</div><div class="stat-value">156</div></div>
          <div class="stat-icon si-purple">👥</div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header">
          <div>
            <div class="panel-title">Calendario de Disponibilidad</div>
            <div class="panel-sub" id="cal-date-label">martes, 14 de abril de 2026</div>
          </div>
          <div class="cal-nav">
            <button class="btn btn-ghost" id="btn-prev-day">Anterior</button>
            <button class="btn btn-ghost active-btn" id="btn-today">Hoy</button>
            <button class="btn btn-ghost" id="btn-next-day">Siguiente</button>
          </div>
        </div>

        <div class="cal-grid">
          <table class="cal-table" id="cal-table">
            <thead>
              <tr>
                <th></th>
                <th>8:00</th><th>9:00</th><th>10:00</th><th>11:00</th>
                <th>12:00</th><th>13:00</th><th>14:00</th><th>15:00</th>
                <th>16:00</th><th>17:00</th><th>18:00</th><th>19:00</th>
                <th>20:00</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Cancha 1 – Fútbol</td>
                <td></td><td></td>
                <td><div class="cal-event ce-green">Reservado<br><small>2h</small></div></td>
                <td></td><td></td><td></td><td></td><td></td>
                <td><div class="cal-event ce-green">Reservado<br><small>1h</small></div></td>
                <td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>Cancha 2 – Básquet</td>
                <td></td><td></td><td></td><td></td>
                <td><div class="cal-event ce-blue">Reservado<br><small>Club Deportivo</small></div></td>
                <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>Cancha 3 – Tenis</td>
                <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                <td><div class="cal-event ce-red">Mantenimiento</div></td>
                <td></td><td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>Cancha 4 – Vóley</td>
                <td></td><td></td><td></td><td></td><td></td>
                <td><div class="cal-event ce-green">Reservado<br><small>Ana López</small></div></td>
                <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

<!-- Modal CSS Only fallback -->
<div class="modal-overlay" id="modal-reserva" onclick="if(event.target===this) this.classList.remove('open')">
  <div class="modal">
    <div class="modal-header">
      <h3>📅 Nueva Reserva</h3>
      <button class="modal-close" onclick="document.getElementById('modal-reserva').classList.remove('open')">✕</button>
    </div>
    <div class="form-group"><label>Cliente</label><input type="text" placeholder="Nombre del cliente" /></div>
    <div class="form-group"><label>Cancha</label>
      <select><option>Cancha 1 – Fútbol</option><option>Cancha 2 – Básquet</option><option>Cancha 3 – Tenis</option><option>Cancha 4 – Vóley</option></select>
    </div>
    <div class="grid-2-col">
      <div class="form-group"><label>Fecha</label><input type="date" /></div>
      <div class="form-group"><label>Hora</label><input type="time" /></div>
    </div>
    <div class="form-group"><label>Duración</label>
      <select><option>1 hora</option><option>2 horas</option><option>3 horas</option></select>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('modal-reserva').classList.remove('open')">Cancelar</button>
      <button class="btn btn-accent" onclick="document.getElementById('modal-reserva').classList.remove('open')">Guardar Reserva</button>
    </div>
  </div>
</div>

<script>
  let currentDate = new Date('2026-04-14T12:00:00');
  const dateLabel = document.getElementById('cal-date-label');
  
  function updateDateLabel() {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateLabel.textContent = currentDate.toLocaleDateString('es-ES', options);
  }

  document.getElementById('btn-prev-day').addEventListener('click', function() {
    currentDate.setDate(currentDate.getDate() - 1);
    updateDateLabel();
    document.querySelectorAll('.cal-nav .btn').forEach(b => b.classList.remove('active-btn'));
    this.classList.add('active-btn');
    document.querySelectorAll('.cal-event').forEach(el => el.style.opacity = '0.2');
  });

  document.getElementById('btn-next-day').addEventListener('click', function() {
    currentDate.setDate(currentDate.getDate() + 1);
    updateDateLabel();
    document.querySelectorAll('.cal-nav .btn').forEach(b => b.classList.remove('active-btn'));
    this.classList.add('active-btn');
    document.querySelectorAll('.cal-event').forEach(el => el.style.opacity = '0.2');
  });

  document.getElementById('btn-today').addEventListener('click', function() {
    currentDate = new Date('2026-04-14T12:00:00');
    updateDateLabel();
    document.querySelectorAll('.cal-nav .btn').forEach(b => b.classList.remove('active-btn'));
    this.classList.add('active-btn');
    document.querySelectorAll('.cal-event').forEach(el => el.style.opacity = '1');
  });
</script>
