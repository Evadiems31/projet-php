<?php
session_start();
require 'db.php';

// Sécurité : utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Vérifier si l'id de la tâche existe
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Récupération de la tâche selon le rôle
if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}

$task = $stmt->fetch();

// Si la tâche n'existe pas ou n'appartient pas à l'utilisateur
if (!$task) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card">
        <div class="card-header">Modifier la tâche</div>
        <div class="card-body">

            <form method="POST" action="action.php">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="<?= htmlspecialchars($task['title']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"><?= htmlspecialchars($task['description']) ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    Enregistrer
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Annuler
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
