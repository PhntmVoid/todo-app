# Todo App - Application de Gestion de Tâches

Une application web simple pour gérer une liste de tâches (Todo), développée en PHP avec une architecture MVC, PDO et MySQL.

### Prérequis
- PHP 8.0+
- MySQL 5.7+
- Apache ou serveur PHP intégré

### Installation

**1. Configurer PHP**
```powershell
# Trouver où PHP est installé
where.exe php

# Aller dans le dossier PHP
cd "C:\Program Files\php-8.5.2"

# Créer un fichier php.ini (si n'existe pas)
copy php.ini-development php.ini
```

**2. Activer les extensions MySQL dans php.ini**
Ouvrez `php.ini` et trouvez ces lignes, enlevez le `;` au début:
```ini
extension=pdo_mysql
extension=mysqli
```

Configurez aussi le répertoire des extensions:
```ini
extension_dir = "C:\Program Files\php-8.5.1\ext"
```

**3. Initialiser la base de données**
```powershell
cd "C:\Users\Stpn_Angelo\Documents\Ynov\YTrack\PHP\todo-app"
php init_db.php
```

**4. Démarrer le serveur PHP**
```powershell
php -S localhost:8000 -t public
```

**5. Ouvrir dans le navigateur**
```
http://localhost:8000
```

---

## 📚 Guide Complet

### Architecture MVC

L'application utilise le pattern **Model-View-Controller** :

```
REQUEST (navigateur)
   ↓
public/index.php (ROUTER)
   ↓
TodoController.php (CONTROLLER)
   ↓
Todo.php (MODEL)
   ↓
MySQL Database
   ↓
View HTML (views/*.php)
   ↓
RESPONSE (affichage)
```

### Comment ça marche?

#### 1. **config/Database.php** - La Connexion
Gère la connexion à MySQL avec PDO:
```php
$database = new Database();
$pdo = $database->getConnection();  // Récupère la connexion
```

**Principales méthodes:**
- `connect()` - Crée la connexion PDO
- `getConnection()` - Retourne la connexion

#### 2. **models/Todo.php** - Le Modèle (CRUD)
Toutes les opérations sur la base de données:
```php
$todoModel->getAll()                      // Récupère toutes les tâches
$todoModel->getById($id)                  // Récupère une tâche par ID
$todoModel->create($title, $description)  // Crée une tâche
$todoModel->update($id, $title, $desc)    // Modifie une tâche
$todoModel->delete($id)                   // Supprime une tâche
$todoModel->toggleComplete($id, $status)  // Marque complété/non complété
$todoModel->getTotalCount()               // Compte total
$todoModel->getCompletedCount()           // Compte les complétées
```

#### 3. **controllers/TodoController.php** - Le Contrôleur
Coordonne les actions:
```php
$controller->index()              // Affiche la liste
$controller->create()             // Affiche formulaire création
$controller->store()              // Enregistre en BD
$controller->edit()               // Affiche formulaire édition
$controller->update()             // Met à jour en BD
$controller->delete()             // Supprime de la BD
$controller->toggleComplete()     // Change le statut
```

#### 4. **views/** - L'Interface
- `index.php` - Liste des tâches avec statistiques
- `create.php` - Formulaire pour ajouter une tâche
- `edit.php` - Formulaire pour éditer une tâche

#### 5. **public/index.php** - Le Routeur
Dirige les requêtes vers les bonnes actions:
```
?action=create              → affiche formulaire création
?action=store               → enregistre la tâche
?action=edit&id=1           → affiche formulaire édition
?action=update              → met à jour la tâche
?action=delete&id=1         → supprime la tâche
?action=toggleComplete&id=1 → change le statut
?action=index (défaut)      → affiche la liste
```

---

### Flux d'une Requête Complète (Exemple: Ajouter une tâche)

```
1. Utilisateur clique "Nouvelle tâche"
   ↓
2. URL change: http://localhost:8000/index.php?action=create
   ↓
3. public/index.php (router) lit ?action=create
   ↓
4. Router appelle: $controller->create()
   ↓
5. TodoController affiche: views/create.php
   ↓
6. Utilisateur voit le formulaire et le remplit
   ↓
7. Utilisateur clique "Créer" (formulaire POST)
   ↓
8. Requête: POST index.php?action=store
   ↓
9. Router appelle: $controller->store()
   ↓
10. TodoController:
    - Récupère: $_POST['title'] et $_POST['description']
    - Valide les données (titre obligatoire)
    - Appelle: $todoModel->create($title, $description)
    ↓
11. Todo (Model) exécute:
    INSERT INTO todos (title, description) VALUES (...)
    ↓
12. TodoController définit: $_SESSION['success'] = 'Tâche créée!'
    ↓
13. TodoController redirige: header('Location: index.php')
    ↓
14. Navigateur recharge la page
    ↓
15. public/index.php reçoit (pas d'action) → action=index
    ↓
16. Router appelle: $controller->index()
    ↓
17. TodoController appelle: $todos = $todoModel->getAll()
    ↓
18. Todo retourne toutes les tâches de la BD
    ↓
19. TodoController affiche: views/index.php avec $todos
    ↓
20. Utilisateur voit la nouvelle tâche dans la liste!
```

---

## Structure de la Base de Données

**Table: `todos`**
```sql
CREATE TABLE todos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT,
    completed BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | INT | Identifiant unique auto-incrémenté |
| `title` | VARCHAR(255) | Titre de la tâche (obligatoire) |
| `description` | LONGTEXT | Description détaillée (optionnel) |
| `completed` | BOOLEAN | 0 = non fait, 1 = terminé |
| `created_at` | TIMESTAMP | Date création (auto) |
| `updated_at` | TIMESTAMP | Date modification (auto) |

---

## 🔍 Accéder à la Base de Données

### Via phpMyAdmin (Web)
```
http://localhost/phpmyadmin
- Username: root
- Password: (laisser vide)
```

### Via MySQL CLI
```powershell
mysql -u root -p
# Laisser password vide (appuyer sur Entrée)

USE todo_app;
SELECT * FROM todos;
```

### Voir toutes les tâches depuis terminal
```powershell
mysql -u root -e "SELECT * FROM todo_app.todos;"
```

---

## Fonctionnalités

✓ **Afficher** la liste des tâches  
✓ **Ajouter** une nouvelle tâche  
✓ **Modifier** une tâche existante  
✓ **Supprimer** une tâche  
✓ **Marquer** une tâche comme complétée/non complétée  
✓ **Statistiques** en temps réel (total, complétées, à faire)  
✓ **Sécurité** : PDO préparées, échappement des données  

---

## Configuration

### Configuration de la Base de Données

Modifier `config/Database.php` si nécessaire :

```php
private $host = 'localhost';        // Adresse du serveur MySQL
private $db_name = 'todo_app';      // Nom de la base de données
private $db_user = 'root';          // Utilisateur MySQL
private $db_password = '';          // Mot de passe MySQL
```

---

## Sécurité

### Requêtes Préparées (PDO)

Tous les accès à la base de données utilisent des requêtes préparées :

```php
$stmt = $pdo->prepare("SELECT * FROM todos WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
```

**Avantages:**
- Prévient les attaques SQL injection
- Plus rapide (requête compilée)
- Plus lisible

### Échappement des Données

Toutes les données affichées sont échappées avec `htmlspecialchars()` :

```php
echo htmlspecialchars($todo['title']);
```

**Avantages:**
- Prévient les attaques XSS
- Affiche correctement les caractères spéciaux

---

## Utilisation

### Ajouter une Tâche

1. Cliquez sur "Nouvelle tâche"
2. Remplissez le formulaire (titre obligatoire, description optionnel)
3. Cliquez sur "Créer la tâche"

### Modifier une Tâche

1. Cliquez sur "Modifier" pour la tâche concernée
2. Modifiez les informations
3. Cliquez sur "Mettre à jour"

### Marquer comme Complétée

Cliquez sur "Done" ou "Undo" pour basculer l'état de la tâche.

### Supprimer une Tâche

Cliquez sur "Delete" pour supprimer la tâche.

---

## Structure du Projet

```
todo-app/
├── config/
│   └── Database.php           # Configuration et connexion à la BD
├── models/
│   └── Todo.php               # Model - Opérations sur la BD (CRUD)
├── controllers/
│   └── TodoController.php     # Controller - Logique métier
├── views/
│   ├── index.php              # Vue - Liste des tâches
│   ├── create.php             # Vue - Formulaire création
│   └── edit.php               # Vue - Formulaire édition
├── public/
│   └── index.php              # Point d'entrée (router)
├── init_db.php                # Script d'initialisation BD
├── config.php                 # Config simple (si utilisé)
└── README.md                  # Documentation
```

---

## Résumé MVC

| Couche | Fichier | Rôle |
|--------|---------|------|
| **M**odel | `models/Todo.php` | Parle à la BD, retourne les données |
| **V**iew | `views/*.php` | Affiche les données en HTML |
| **C**ontroller | `controllers/TodoController.php` | Coordonne Model et View |
| **Router** | `public/index.php` | Dirige les requêtes |
| **DB** | `config/Database.php` | Connexion MySQL |

**Flux: Router → Controller → Model → BD → View → HTML**

---

## Dépannage

### "Could not find driver"
- Assurez-vous que `pdo_mysql` est activé dans php.ini
- Vérifiez que `extension_dir` pointe vers le bon dossier

### "Connection failed"
- Vérifiez que MySQL est en cours d'exécution
- Vérifiez les paramètres dans `config/Database.php`

### Les données ne s'affichent pas
- Exécutez: `php init_db.php`
- Vérifiez que la base de données `todo_app` existe
- Vérifiez que la table `todos` existe

---

## Technologies Utilisées

- **PHP 8.0+** : Serveur backend
- **MySQL 5.7+** : Base de données
- **PDO** : Accès sécurisé à la base de données
- **HTML5** : Structure
- **CSS3** : Style
- **Sessions PHP** : Messages de feedback

---

## ✅ Critères de Réussite

✅ Le CRUD fonctionne correctement (Create, Read, Update, Delete)  
✅ MVC respecté (SQL uniquement dans les Models)  
✅ PDO et requêtes préparées utilisées partout  
✅ Projet organisé, lisible et maintenable  
✅ Données affichées échappées (sécurité)  
✅ Marquer une tâche comme complétée/non complétée  
 
