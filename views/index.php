<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App - Gestion des Tâches</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>📝 Todo App</h1>
            <p>Gestion simple et efficace de vos tâches</p>
            <div class="stats">
                <div class="stat">
                    <div class="stat-number"><?php echo htmlspecialchars($totalTodoCount); ?></div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?php echo htmlspecialchars($completedTodoCount); ?></div>
                    <div class="stat-label">Complétées</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?php echo htmlspecialchars($totalTodoCount - $completedTodoCount); ?></div>
                    <div class="stat-label">À faire</div>
                </div>
            </div>
        </header>

        <main>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    ✓ <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    ✕ <?php echo htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="btn-group">
                <a href="index.php?action=create" class="btn btn-primary">+ Ajouter une tâche</a>
            </div>

            <?php if (count($allTodos) > 0): ?>
                <ul class="todo-list">
                    <?php foreach ($allTodos as $todo): ?>
                        <li class="todo-item <?php echo $todo['completed'] ? 'completed' : ''; ?>">
                            <div class="todo-content">
                                <div class="todo-title"><?php echo htmlspecialchars($todo['title']); ?></div>
                                <?php if (!empty($todo['description'])): ?>
                                    <div class="todo-description"><?php echo htmlspecialchars($todo['description']); ?></div>
                                <?php endif; ?>
                                <div class="todo-date">
                                    Créée le <?php echo date('d/m/Y à H:i', strtotime($todo['created_at'])); ?>
                                </div>
                                <div class="todo-actions">
                                    <a href="index.php?action=toggleComplete&id=<?php echo $todo['id']; ?>&completed=<?php echo $todo['completed']; ?>" class="btn btn-toggle">
                                        <?php echo $todo['completed'] ? '↺ Remettre à faire' : '✓ Marquer comme faite'; ?>
                                    </a>
                                    <a href="index.php?action=edit&id=<?php echo $todo['id']; ?>" class="btn btn-edit">✎ Modifier</a>
                                    <a href="index.php?action=delete&id=<?php echo $todo['id']; ?>" class="btn btn-delete" onclick="return confirm('Êtes-vous sûr ?');">🗑 Supprimer</a>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h2>Aucune tâche</h2>
                    <p>Commencez par ajouter votre première tâche !</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>