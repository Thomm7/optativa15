<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SportCenter – Reserva de Canchas</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/global.css" />
  <link rel="stylesheet" href="css/index.css" />
</head>

<body>

  <header>
    <div id="notification-bar" style="display: none; padding: 15px; text-align: center; color: #fff;"></div>
    <div class="top-bar">
      <a href="index.php?page=logout" class="top-back">← Cerrar sesión / Cambiar cuenta</a>
    </div>
  </header>

  <main id="page-cliente">
    <form class="cliente-layout" action="index.php?page=do_reserve" method="POST" style="margin-top: 20px;">
      <!-- COLUMNA IZQUIERDA -->
      <div class="cliente-main">
        <h1 class="reserva-title">Reserva de Canchas</h1>
        <p class="reserva-sub">Selecciona tu cancha, horario y equipamiento deportivo</p>

        <!-- PASO 1: CANCHA -->
        <section class="c-panel">
          <h3>1. Selecciona una Cancha</h3>
          <div class="cancha-grid">

            <input type="radio" name="cancha" id="c1" class="radio-sel" checked>
            <label for="c1" class="cancha-card">
              <div class="cancha-top">
                <div>
                  <div class="cancha-name">Cancha 1</div>
                  <div class="cancha-sport">Fútbol</div>
                </div>
                <span class="pin-icon">📍</span>
              </div>
              <div class="cancha-price">$ 35,000 <span>/ hora</span></div>
            </label>

            <input type="radio" name="cancha" id="c2" class="radio-sel">
            <label for="c2" class="cancha-card">
              <div class="cancha-top">
                <div>
                  <div class="cancha-name">Cancha 2</div>
                  <div class="cancha-sport">Básquet</div>
                </div>
                <span class="pin-icon">📍</span>
              </div>
              <div class="cancha-price">$ 25,000 <span>/ hora</span></div>
            </label>

            <input type="radio" name="cancha" id="c3" class="radio-sel">
            <label for="c3" class="cancha-card">
              <div class="cancha-top">
                <div>
                  <div class="cancha-name">Cancha 3</div>
                  <div class="cancha-sport">Tenis</div>
                </div>
                <span class="pin-icon">📍</span>
              </div>
              <div class="cancha-price">$ 30,000 <span>/ hora</span></div>
            </label>

            <input type="radio" name="cancha" id="c4" class="radio-sel">
            <label for="c4" class="cancha-card">
              <div class="cancha-top">
                <div>
                  <div class="cancha-name">Cancha 4</div>
                  <div class="cancha-sport">Vóley</div>
                </div>
                <span class="pin-icon">📍</span>
              </div>
              <div class="cancha-price">$ 20,000 <span>/ hora</span></div>
            </label>

          </div>
        </section>

        <!--  FECHA Y HORARIO -->
        <section class="c-panel">
          <h3>2. Selecciona Fecha y Horario</h3>
          <span class="mes-label">abril de 2026</span>

          <div class="dates-slider">
            <input type="radio" name="fecha" id="d21" class="radio-sel" checked>
            <label for="d21" class="date-box"><div class="date-dayName">DOM</div><div class="date-dayNum">21</div></label>
            <input type="radio" name="fecha" id="d22" class="radio-sel">
            <label for="d22" class="date-box"><div class="date-dayName">LUN</div><div class="date-dayNum">22</div></label>
            <input type="radio" name="fecha" id="d23" class="radio-sel">
            <label for="d23" class="date-box"><div class="date-dayName">MAR</div><div class="date-dayNum">23</div></label>
            <input type="radio" name="fecha" id="d24" class="radio-sel">
            <label for="d24" class="date-box"><div class="date-dayName">MIÉ</div><div class="date-dayNum">24</div></label>
            <input type="radio" name="fecha" id="d25" class="radio-sel">
            <label for="d25" class="date-box"><div class="date-dayName">JUE</div><div class="date-dayNum">25</div></label>
            <input type="radio" name="fecha" id="d26" class="radio-sel">
            <label for="d26" class="date-box"><div class="date-dayName">VIE</div><div class="date-dayNum">26</div></label>
            <input type="radio" name="fecha" id="d27" class="radio-sel">
            <label for="d27" class="date-box"><div class="date-dayName">SÁB</div><div class="date-dayNum">27</div></label>
          </div>

          <p class="horarios-title">Horarios Disponibles</p>
          <div class="horarios-grid">
            <input type="radio" name="hora" id="h8" class="radio-sel"><label for="h8" class="hora-btn">08:00</label>
            <input type="radio" name="hora" id="h9" class="radio-sel"><label for="h9" class="hora-btn">09:00</label>
            <input type="radio" name="hora" id="h10" class="radio-sel"><label for="h10" class="hora-btn">10:00</label>
            <input type="radio" name="hora" id="h11" class="radio-sel" checked><label for="h11" class="hora-btn">11:00</label>
            <input type="radio" name="hora" id="h12" class="radio-sel"><label for="h12" class="hora-btn">12:00</label>
            <input type="radio" name="hora" id="h13" class="radio-sel"><label for="h13" class="hora-btn">13:00</label>
            <input type="radio" name="hora" id="h14" class="radio-sel"><label for="h14" class="hora-btn">14:00</label>
            <input type="radio" name="hora" id="h15" class="radio-sel"><label for="h15" class="hora-btn">15:00</label>
            <input type="radio" name="hora" id="h16" class="radio-sel"><label for="h16" class="hora-btn">16:00</label>
          </div>

          <div style="margin-top: 30px;">
            <span class="label-mini">Duración</span>
            <div class="horarios-grid">
              <input type="radio" name="duracion" id="dur1" class="radio-sel" checked>
              <label for="dur1" class="hora-btn">1h</label>
              <input type="radio" name="duracion" id="dur2" class="radio-sel">
              <label for="dur2" class="hora-btn">2h</label>
              <input type="radio" name="duracion" id="dur3" class="radio-sel">
              <label for="dur3" class="hora-btn">3h</label>
              <input type="radio" name="duracion" id="dur4" class="radio-sel">
              <label for="dur4" class="hora-btn">4h</label>
            </div>
          </div>
        </section>

        <!-- PASO 3: EQUIPAMIENTO -->
        <section class="c-panel">
          <h3>3. Equipamiento Adicional (Opcional)</h3>
          <div class="eq-list">
            <input type="checkbox" id="eq1" class="radio-sel">
            <label for="eq1" class="eq-item">
              <span class="eq-icon">⚽</span>
              <div class="eq-info"><div class="eq-name">Balón de Fútbol</div><div class="eq-disp">15 disponibles</div></div>
              <div class="eq-price">$ 5,000</div>
            </label>
            <input type="checkbox" id="eq2" class="radio-sel">
            <label for="eq2" class="eq-item">
              <span class="eq-icon">🏀</span>
              <div class="eq-info"><div class="eq-name">Balón de Básquet</div><div class="eq-disp">10 disponibles</div></div>
              <div class="eq-price">$ 5,000</div>
            </label>
          </div>
        </section>
      </div>

      <!-- COLUMNA DERECHA: RESUMEN -->
      <aside class="cliente-side">
        <div class="resumen-title">Resumen de Reserva</div>

        <div class="sum-group">
          <div class="sum-label">CANCHA</div>
          <div class="sum-val-main" id="sum-cancha-name">—</div>
          <div class="sum-val-sub" id="sum-cancha-sport">—</div>
        </div>

        <div class="sum-group">
          <div class="sum-label">FECHA Y HORA</div>
          <div class="sum-fecha" id="sum-fecha">—</div>
          <div class="sum-fecha" id="sum-hora">—</div>
        </div>

        <div class="sum-group">
          <div class="sum-label">DESGLOSE</div>
          <div id="sum-desglose">—</div>
        </div>

        <div class="desglose-total">
          <span>Total</span>
          <span id="sum-total">$ 0</span>
        </div>

        <input type="hidden" name="total" id="input-total" value="0">
        <button type="submit" class="btn-reserva" style="border:none; cursor:pointer; width: 100%;">Confirmar Reserva</button>
      </aside>
    </form>
  </main>

  <footer>
    <div>
      &copy; 2026 SportCenter. Todos los derechos reservados.
    </div>
  </footer>

  <script>
    var canchas = {
      c1: { nombre: 'Cancha 1', deporte: 'Fútbol', precio: 35000 },
      c2: { nombre: 'Cancha 2', deporte: 'Básquet', precio: 25000 },
      c3: { nombre: 'Cancha 3', deporte: 'Tenis', precio: 30000 },
      c4: { nombre: 'Cancha 4', deporte: 'Vóley', precio: 20000 }
    };

    var equipos = {
      eq1: { nombre: 'Balón de Fútbol', precio: 5000 },
      eq2: { nombre: 'Balón de Básquet', precio: 5000 }
    };

    var fechas = {
      d21: 'dom, 21 de abr', d22: 'lun, 22 de abr', d23: 'mar, 23 de abr',
      d24: 'mié, 24 de abr', d25: 'jue, 25 de abr', d26: 'vie, 26 de abr', d27: 'sáb, 27 de abr'
    };

    function actualizarResumen() {
      // Cancha
      var canchaInput = document.querySelector('input[name="cancha"]:checked');
      var pCancha = 0;
      if (canchaInput) {
        var c = canchas[canchaInput.id];
        document.getElementById('sum-cancha-name').textContent = c.nombre;
        document.getElementById('sum-cancha-sport').textContent = c.deporte;
        pCancha = c.precio;
      }

      // Fecha
      var fechaInput = document.querySelector('input[name="fecha"]:checked');
      document.getElementById('sum-fecha').textContent = fechaInput ? '📅 ' + fechas[fechaInput.id] : '—';

      // Hora y Duración
      var horaInput = document.querySelector('input[name="hora"]:checked');
      var durInput = document.querySelector('input[name="duracion"]:checked');
      var horaTxt = horaInput ? horaInput.id.replace('h', '') + ':00' : '—';
      var dur = durInput ? parseInt(durInput.id.replace('dur', '')) : 1;
      document.getElementById('sum-hora').textContent = '🕐 ' + horaTxt + ' — ' + dur + 'h';

      // Desglose
      var total = pCancha * dur;
      var html = '<div class="desglose-row"><span>' + (canchaInput ? canchas[canchaInput.id].nombre : 'Cancha') + ' (' + dur + 'h)</span><span>$ ' + (pCancha * dur).toLocaleString() + '</span></div>';
      
      document.querySelectorAll('input[type="checkbox"]:checked').forEach(function(cb) {
        var eq = equipos[cb.id];
        if (eq) {
          total += eq.precio * dur;
          html += '<div class="desglose-row"><span>' + eq.nombre + '</span><span>$ ' + (eq.precio * dur).toLocaleString() + '</span></div>';
        }
      });

      document.getElementById('sum-desglose').innerHTML = html;
      document.getElementById('sum-total').textContent = '$ ' + total.toLocaleString();
      document.getElementById('input-total').value = total;
    }

    document.querySelectorAll('input').forEach(i => i.addEventListener('change', actualizarResumen));
    actualizarResumen();

    // Comprobar si hay un mensaje de éxito o error en la URL
    const urlParams = new URLSearchParams(window.location.search);
    const notifBar = document.getElementById('notification-bar');
    if(urlParams.has('success')) {
      notifBar.style.display = 'block';
      notifBar.style.background = 'var(--success)';
      notifBar.textContent = '¡Reserva guardada con éxito!';
    } else if(urlParams.has('error')) {
      notifBar.style.display = 'block';
      notifBar.style.background = 'var(--danger)';
      notifBar.textContent = 'Ocurrió un error al guardar la reserva. Inténtalo nuevamente.';
    }
  </script>
</body>
</html>