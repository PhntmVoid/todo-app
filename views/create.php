<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Tâche - Todo App</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Ajouter une Tâche</h1>
        </header>

        <main>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    ✕ <?php echo htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form method="POST" action="index.php?action=store">
                <div class="form-group">
                    <label for="title">Titre *</label>
                    <input type="text" id="title" name="title" placeholder="Entrez le titre de votre tâche..." required autofocus>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Ajoutez une description (optionnel)..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">✓ Créer la tâche</button>
                    <a href="index.php" class="btn btn-secondary">✕ Annuler</a>
                </div>
            </form>
        </main>
    </div>
</body>

</html>