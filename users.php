<?php
session_start();
require 'db.php';

// Sécurité : admin uniquement
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Récupération des utilisateurs
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Gestion des utilisateurs</h3>
        <a href="index.php" class="btn btn-secondary">Retour</a>
    </div>

    <!-- AJOUT UTILISATEUR -->
    <div class="card mb-4">
        <div class="card-header">Ajouter un utilisateur</div>
        <div class="card-body">
            <form method="POST" action="user_action.php">
                <div class="mb-2">
                    <input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur" required>
                </div>
                <div class="mb-2">
                    <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                </div>
                <div class="mb-2">
                    <select name="role" class="form-select">
                        <option value="user">Utilisateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <button type="submit" name="add_user" class="btn btn-primary">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- LISTE UTILISATEURS -->
    <div class="card">
        <div class="card-header">Liste des utilisateurs</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= $user['role'] ?></td>
                        <td>
                            <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-info btn-sm">
                                Modifier
                            </a>

                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="user_action.php?delete=<?= $user['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer cet utilisateur ?')">
                                    Supprimer
                                </a>
                            <?php endif; ?>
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
