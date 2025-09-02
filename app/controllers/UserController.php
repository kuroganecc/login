<?php
session_start();
include_once('../app/models/Database.php');
include_once('../app/models/User.php');

class UserController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->username = $_POST['username'];
            if ($this->user->readOne()) {
                if (password_verify($_POST['password'], $this->user->password)) {
                    $_SESSION['user_id'] = $this->user->id;
                    // La redirección ahora apunta a la lista de usuarios
                    header('Location: /login/public/index.php?url=users');
                    exit();
                }
            }
            $error = "Nombre de usuario o contraseña incorrectos.";
            include '../app/views/login.php';
        } else {
            include '../app/views/login.php';
        }
    }

    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        include '../app/views/dashboard.php';
    }

    public function listUsers() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        $stmt = $this->user->readAll();
        include '../app/views/user_list.php';
    }

    public function createUser() {
        // La protección de sesión fue eliminada para permitir el registro público.
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->username = $_POST['username'];
            $this->user->password = $_POST['password'];
            
            if ($this->user->create()) {
                $_SESSION['message'] = "¡Usuario creado con éxito!";
                $_SESSION['message_type'] = "success";
                header('Location: /login/public/index.php?url=users');
                exit();
            } else {
                $error = "Error al crear el usuario. Intente de nuevo.";
                include '../app/views/create_user.php';
            }
        } else {
            include '../app/views/create_user.php';
        }
    }

    public function editUser() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        
        // Maneja la solicitud GET (cuando el usuario hace clic en el enlace "Editar")
        if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
            $this->user->id = $_GET['id'];
            $this->user->readOne(); // Carga los datos del usuario en el objeto $this->user
            include '../app/views/edit_user.php';
        } 
        // Maneja la solicitud POST (cuando el usuario envía el formulario de edición)
        else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $this->user->id = $_POST['id'];
            $this->user->username = $_POST['username'];
            if ($this->user->update()) {
                header('Location: /login/public/index.php?url=users');
                exit();
            } else {
                $error = "Error al actualizar el usuario.";
                $this->user->readOne(); // Recarga los datos del usuario en caso de error
                include '../app/views/edit_user.php';
            }
        } else {
            // Si no hay un ID válido, redirige a la lista de usuarios.
            header('Location: /login/public/index.php?url=users');
            exit();
        }
    }
    // Agrega este nuevo método
    public function editUserForm() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        if (isset($_GET['id'])) {
            $this->user->id = $_GET['id'];
            $this->user->readOne();
            // Incluye solo el formulario, sin el HTML completo de la página
            include '../app/views/edit_user.php'; 
        }
    }
    // En app/controllers/UserController.php
    public function searchUsers() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        
        $search_term = isset($_GET['q']) ? $_GET['q'] : '';
        
        // Asumiendo que ya agregaste el método searchByName() en tu modelo User.php
        $stmt = $this->user->searchByName($search_term);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode($results);
        exit();
    }

    public function deleteUser($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login/public/index.php?url=login');
            exit();
        }
        $this->user->id = $id;
        if ($this->user->delete()) {
            header('Location: /login/public/index.php?url=users');
            exit();
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /login/public/index.php?url=login');
        exit();
    }
}
?>