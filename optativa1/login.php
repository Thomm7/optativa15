<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SportCenter – Autenticación</title>
  <meta name="description" content="Acceso al panel administrativo de SportCenter." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="css/global.css" />
  <link rel="stylesheet" href="css/login.css" />
  <style>
    .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; }
    .alert-error { background-color: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
    .alert-success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
    
    /* Pequeño hack para ocultar y mostrar formularios sin JS complejo */
    #register-form { display: none; }
    .show-register #login-form { display: none; }
    .show-register #register-form { display: block; }
  </style>
</head>

<body>

  <main id="page-login" class="page active">
    <div class="auth-left">
      <div class="auth-logo">
        <div class="auth-logo-icon">🏆</div>
        <div>
          <h1>SportCenter</h1>
          <p>Gestión Deportiva Profesional</p>
        </div>
      </div>

      <div class="auth-features">
        <div class="auth-feature">
          <div class="auth-feature-icon">📅</div>
          <div>
            <h3>Gestión de Canchas</h3>
            <p>Administra reservas y disponibilidad en tiempo real</p>
          </div>
        </div>
        <div class="auth-feature">
          <div class="auth-feature-icon">📦</div>
          <div>
            <h3>Control de Inventario</h3>
            <p>Gestiona equipamiento deportivo y su disponibilidad</p>
          </div>
        </div>
        <div class="auth-feature">
          <div class="auth-feature-icon">📊</div>
          <div>
            <h3>Reportes y Análisis</h3>
            <p>Visualiza métricas y KPIs de tu negocio</p>
          </div>
        </div>
      </div>

      <div class="auth-testimonial">
        <blockquote>"SportCenter ha transformado completamente la manera en que gestionamos nuestro complejo."
        </blockquote>
        <div class="auth-testimonial-author">
          <div class="auth-avatar">TS</div>
          <div>
            <h4>Thomas Santiago</h4>
            <p>Director, Club Deportivo Central</p>
          </div>
        </div>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-form-box" id="form-container">
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <!-- Formulario de Login -->
        <div id="login-form">
            <h2>Iniciar Sesión</h2>
            <p>Ingresa tus credenciales para acceder</p>

            <form action="index.php?page=do_login" method="POST">
                <div class="form-group">
                <label for="login-email">Correo Electrónico</label>
                <input type="email" id="login-email" name="email" placeholder="tu@email.com" required />
                </div>

                <div class="form-group">
                <label for="login-pass">Contraseña</label>
                <div class="input-wrap">
                    <input type="password" id="login-pass" name="password" placeholder="••••••••" required />
                </div>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 15px; width: 100%;">Iniciar Sesión</button>
            </form>

            <div class="register-link" style="margin-top: 20px; text-align: center;">
            ¿No tienes una cuenta? <span class="link-accent" onclick="document.getElementById('form-container').classList.add('show-register');" style="cursor: pointer;">Regístrate aquí</span>
            </div>
        </div>

        <!-- Formulario de Registro -->
        <div id="register-form">
            <h2>Crear Cuenta</h2>
            <p>Regístrate para comenzar a usar SportCenter</p>

            <form action="index.php?page=do_register" method="POST">
                <div class="form-group">
                <label for="reg-name">Nombre Completo</label>
                <input type="text" id="reg-name" name="name" placeholder="Tu nombre" required />
                </div>

                <div class="form-group">
                <label for="reg-email">Correo Electrónico</label>
                <input type="email" id="reg-email" name="email" placeholder="tu@email.com" required />
                </div>

                <div class="form-group">
                <label for="reg-pass">Contraseña</label>
                <div class="input-wrap">
                    <input type="password" id="reg-pass" name="password" placeholder="••••••••" required />
                </div>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 15px; width: 100%;">Registrarme</button>
            </form>

            <div class="register-link" style="margin-top: 20px; text-align: center;">
            ¿Ya tienes cuenta? <span class="link-accent" onclick="document.getElementById('form-container').classList.remove('show-register');" style="cursor: pointer;">Inicia sesión aquí</span>
            </div>
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border); text-align: center;">
            <a href="index.html" class="btn btn-ghost" style="width: 100%; justify-content: center;">
                🌐 Ir a Reservar (Vista Cliente)
            </a>
        </div>

      </div>
    </div>
  </main>

</body>

</html>
