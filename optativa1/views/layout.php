<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportCenter – Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        /* Toques premium adicionales */
        :root {
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
        }
        .panel {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
        }
        .sidebar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(15px);
        }
    </style>
</head>
<body>

<div id="page-app" class="page active">
    <!-- Mobile Header -->
    <header class="mobile-header">
        <div class="sidebar-logo">
            <span>SportCenter</span>
        </div>
        <button class="hamburger" id="hamburger-open">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </header>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <span>SportCenter</span>
            <button class="hamburger-close" id="hamburger-close">&times;</button>
        </div>
        <div class="sidebar-nav">
            <a href="index.php?page=canchas" class="nav-item <?php echo $page == 'canchas' ? 'active' : ''; ?>">
                <span class="nav-icon">📅</span> Calendario de Canchas
            </a>
            <a href="index.php?page=inventario" class="nav-item <?php echo $page == 'inventario' ? 'active' : ''; ?>">
                <span class="nav-icon">📦</span> Inventario de Equipos
            </a>
            <a href="index.php?page=tickets" class="nav-item <?php echo $page == 'tickets' ? 'active' : ''; ?>">
                <span class="nav-icon">🎫</span> Sistema de Tickets
            </a>
            <a href="index.php?page=reportes" class="nav-item <?php echo $page == 'reportes' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span> Reportes de Ventas
            </a>
        </div>
        <div class="sidebar-footer">
            <a href="index.html" class="nav-item">
                <span class="nav-icon">👤</span> Vista Cliente
            </a>
            <a href="index.php?page=logout" class="nav-item" style="color:var(--danger)"><span class="nav-icon">🚪</span> Cerrar Sesión</a>
        </div>
    </nav>

    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Main Content -->
    <main class="main-content">
        <?php 
            // Cargar la vista específica
            include_once "views/{$page}.php";
        ?>
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const openBtn = document.getElementById('hamburger-open');
    const closeBtn = document.getElementById('hamburger-close');

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
        document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
    }

    if (openBtn) openBtn.addEventListener('click', toggleSidebar);
    if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
    if (overlay) overlay.addEventListener('click', toggleSidebar);
</script>

</body>
</html>
