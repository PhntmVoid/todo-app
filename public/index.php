<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Todo.php';
require_once __DIR__ . '/../controllers/TodoController.php';

$database = new Database();
$pdo = $database->getConnection();

$todoModel = new Todo($pdo);

$controller = new TodoController($todoModel);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'toggleComplete':
        $controller->toggleComplete();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
