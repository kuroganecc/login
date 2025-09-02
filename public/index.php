<?php

require_once '../app/controllers/UserController.php';

$controller = new UserController();

$url = isset($_GET['url']) ? $_GET['url'] : 'login';

switch ($url) {
    case 'login':
        $controller->login();
        break;
    case 'dashboard':
        $controller->dashboard();
        break;
    case 'users':
        $controller->listUsers();
        break;
    case 'create_user':
        $controller->createUser();
        break;
    case 'edit_user':
        $controller->editUser();
        break;
    case 'delete_user':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $controller->deleteUser($id);
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'search_users':
        $controller->searchUsers();
        break;
    case 'edit_user_form':
        $controller->editUserForm();
        break;
    case 'search_users':
        $controller->searchUsers();
        break;

    default:
        // Manejar errores 404
        echo "404 - Página no encontrada";
        break;
}
?>
