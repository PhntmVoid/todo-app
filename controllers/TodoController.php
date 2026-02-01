<?php

class TodoController
{
    private $todoRepository;

    public function __construct(Todo $todoRepository)
    {
        $this->todoRepository = $todoRepository;
    }

    public function index()
    {
        $allTodos = $this->todoRepository->getAllTodos();
        $totalTodoCount = $this->todoRepository->getTotalTodoCount();
        $completedTodoCount = $this->todoRepository->getCompletedTodoCount();

        require __DIR__ . '/../views/index.php';
    }

    public function create()
    {
        require __DIR__ . '/../views/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $todoTitle = trim($_POST['title'] ?? '');
            $todoDescription = trim($_POST['description'] ?? '');

            if (empty($todoTitle)) {
                $_SESSION['error'] = 'Le titre est requis.';
                header('Location: index.php?action=create');
                exit;
            }

            if ($this->todoRepository->createTodo($todoTitle, $todoDescription)) {
                $_SESSION['success'] = 'Tâche créée avec succès.';
            } else {
                $_SESSION['error'] = 'Erreur lors de la création de la tâche.';
            }

            header('Location: index.php');
            exit;
        }
    }

    public function edit()
    {
        $todoId = $_GET['id'] ?? null;

        if (!$todoId) {
            $_SESSION['error'] = 'Tâche non trouvée.';
            header('Location: index.php');
            exit;
        }

        $todo = $this->todoRepository->getTodoById($todoId);

        if (!$todo) {
            $_SESSION['error'] = 'Tâche non trouvée.';
            header('Location: index.php');
            exit;
        }

        require __DIR__ . '/../views/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $todoId = $_POST['id'] ?? null;
            $todoTitle = trim($_POST['title'] ?? '');
            $todoDescription = trim($_POST['description'] ?? '');

            if (!$todoId || empty($todoTitle)) {
                $_SESSION['error'] = 'Données invalides.';
                header('Location: index.php');
                exit;
            }

            if ($this->todoRepository->updateTodo($todoId, $todoTitle, $todoDescription)) {
                $_SESSION['success'] = 'Tâche mise à jour avec succès.';
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour de la tâche.';
            }

            header('Location: index.php');
            exit;
        }
    }

    public function delete()
    {
        $todoId = $_GET['id'] ?? null;

        if (!$todoId) {
            $_SESSION['error'] = 'Tâche non trouvée.';
            header('Location: index.php');
            exit;
        }

        if ($this->todoRepository->deleteTodo($todoId)) {
            $_SESSION['success'] = 'Tâche supprimée avec succès.';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression de la tâche.';
        }

        header('Location: index.php');
        exit;
    }

    public function toggleComplete()
    {
        $todoId = $_GET['id'] ?? null;
        $isCompleted = $_GET['completed'] ?? null;

        if (!$todoId || $isCompleted === null) {
            $_SESSION['error'] = 'Données invalides.';
            header('Location: index.php');
            exit;
        }

        $newCompletionStatus = intval($isCompleted) ? 0 : 1;

        if ($this->todoRepository->toggleTodoCompletion($todoId, $newCompletionStatus)) {
            $_SESSION['success'] = $newCompletionStatus ? 'Tâche marquée comme complétée.' : 'Tâche marquée comme non complétée.';
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour.';
        }

        header('Location: index.php');
        exit;
    }
}
