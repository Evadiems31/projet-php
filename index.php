<?php
session_start();
require 'db.php';

// Sécurité : utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Récupération des tâches selon le rôle
if ($role === 'admin') {
    $stmt = $pdo->query("
        SELECT tasks.*, users.username 
        FROM tasks 
        JOIN users ON tasks.user_id = users.id
        ORDER BY tasks.id DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM tasks 
        WHERE user_id = ?
        ORDER BY id DESC
    ");
    $stmt->execute([$user_id]);
}

$tasks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Bienvenue <?= htmlspecialchars($username) ?></h3>
        <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <?php if ($role === 'admin'): ?>
        <a href="users.php" class="btn btn-warning mb-3">Gestion des utilisateurs</a>
    <?php endif; ?>

    <!-- FORMULAIRE AJOUT TÂCHE -->
    <div class="card mb-4">
        <div class="card-header">Ajouter une tâche</div>
        <div class="card-body">
            <form method="POST" action="action.php">
                <div class="mb-2">
                    <input type="text" name="title" class="form-control" placeholder="Titre" required>
                </div>
                <div class="mb-2">
                    <textarea name="description" class="form-control" placeholder="Description"></textarea>
                </div>
                <button type="submit" name="add" class="btn btn-primary">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- LISTE DES TÂCHES -->
    <div class="card">
        <div class="card-header">Liste des tâches</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <?php if ($role === 'admin'): ?>
                            <th>Utilisateur</th>
                        <?php endif; ?>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['description']) ?></td>

                        <?php if ($role === 'admin'): ?>
                            <td><?= htmlspecialchars($task['username']) ?></td>
                        <?php endif; ?>

                        <td>
                            <?php if ($task['status'] == 1): ?>
                                <span class="badge bg-success">Terminée</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">En cours</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($task['status'] == 0): ?>
                                <a href="action.php?done=<?= $task['id'] ?>" class="btn btn-success btn-sm">
                                    Terminer
                                </a>
                            <?php endif; ?>

                            <a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-info btn-sm">
                                Modifier
                            </a>

                            <a href="action.php?delete=<?= $task['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Supprimer cette tâche ?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
