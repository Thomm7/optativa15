<?php
require_once 'models/User.php';

class AuthController {
    
    // Muestra la vista de login/registro
    public function index() {
        // Si ya está logueado, redirigir según su rol
        if(isset($_SESSION['user_id'])) {
            if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
                header("Location: index.php?page=inventario");
            } else {
                header("Location: index.html");
            }
            exit;
        }
        require_once 'login.php';
    }

    // Procesa el inicio de sesión
    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user = new User();
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($user->login($email, $password)) {
                // Login exitoso, guardar datos en sesión
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;
                
                // Asignar rol especial si es el correo del admin
                if($email === 'admin@sportcenter.com') {
                    $_SESSION['user_role'] = 'admin';
                    header("Location: index.php?page=inventario"); // Panel de control
                } else {
                    $_SESSION['user_role'] = 'client';
                    header("Location: index.html"); // Vista del cliente
                }
                exit;
            } else {
                // Login fallido
                $error_msg = "Correo o contraseña incorrectos.";
                require_once 'login.php';
            }
        }
    }

    // Procesa el registro
    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user = new User();
            
            $user->name = $_POST['name'];
            $user->email = $_POST['email'];
            $user->password = $_POST['password'];
            
            // Asignar rol de admin si es el correo específico, de lo contrario cliente
            if($user->email === 'admin@sportcenter.com') {
                $user->role = 'admin';
            } else {
                $user->role = 'client';
            }

            if ($user->emailExists($user->email)) {
                $error_msg = "El correo ya está registrado.";
                require_once 'login.php';
                return;
            }

            if ($user->register()) {
                $success_msg = "Registro exitoso. Ahora puedes iniciar sesión.";
                require_once 'login.php';
            } else {
                $error_msg = "Error al registrar usuario. Inténtalo de nuevo.";
                require_once 'login.php';
            }
        }
    }

    // Cierra la sesión
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
?>
