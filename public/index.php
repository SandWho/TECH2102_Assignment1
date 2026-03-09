<?php

require_once '../config/config.php';

require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/StudentController.php';

$action = $_GET['action'] ?? 'login';

$auth = new AuthController();
$student = new StudentController();

switch ($action) {

    case 'register':
        $auth->showRegister();
        break;

    case 'registerPost':
        $auth->register();
        break;

    case 'login':
        $auth->showLogin();
        break;

    case 'loginPost':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    case 'students':
        $student->index();
        break;

    case 'createStudent':
        $student->create();
        break;

    case 'deleteStudent':
        $student->delete();
        break;

    default:
        $auth->showLogin();
        break;
}