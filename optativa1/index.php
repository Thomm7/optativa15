<?php
session_start();

require_once 'config/database.php';

// Enrutador básico
$page = isset($_GET['page']) ? $_GET['page'] : 'login';


// Incluir el controlador y la vista según la página
switch ($page) {
    case 'cliente':
        include_once 'views/cliente.php';
        break;
    case 'canchas':
        require_once 'controllers/CanchaController.php';
        $controller = new CanchaController();
        $controller->index();
        break;
    case 'inventario':
        require_once 'controllers/AssetController.php';
        $controller = new AssetController();
        $controller->index();
        break;
    case 'tickets':
        require_once 'controllers/TicketController.php';
        $controller = new TicketController();
        $controller->index();
        break;
    case 'reportes':
        require_once 'controllers/ReportController.php';
        $controller = new ReportController();
        $controller->index();
        break;
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->index();
        break;
    case 'do_login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
    case 'do_register':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
    case 'logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    case 'do_reserve':
        require_once 'controllers/ReservationController.php';
        $controller = new ReservationController();
        $controller->store();
        break;
    default:
        // Si no existe la página, redirige a login si no hay sesión, sino a inventario
        if(!isset($_SESSION['user_id'])){
            header("Location: index.php?page=login");
        } else {
            header("Location: index.php?page=inventario");
        }
        break;
}
?>
