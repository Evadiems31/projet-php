<?php
session_start();
require 'db.php';

// sécurité : utilisateur connecté obligatoire
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];


//  AJOUT TÂCHE
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare(
        "INSERT INTO tasks(title, description, status, user_id)
         VALUES (?, ?, 0, ?)"
    );
    $stmt->execute([$title, $description, $user_id]);

    header("Location: index.php");
    exit;
}


//  MODIFIER TÂCHE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    if ($role == 'admin') {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET title=?, description=? WHERE id=?"
        );
        $stmt->execute([$title, $description, $id]);
    } else {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET title=?, description=? WHERE id=? AND user_id=?"
        );
        $stmt->execute([$title, $description, $id, $user_id]);
    }

    header("Location: index.php");
    exit;
}


//  MARQUER COMME TERMINÉE
if (isset($_GET['done'])) {
    $id = $_GET['done'];

    if ($role == 'admin') {
        $stmt = $pdo->prepare("UPDATE tasks SET status=1 WHERE id=?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET status=1 WHERE id=? AND user_id=?"
        );
        $stmt->execute([$id, $user_id]);
    }

    header("Location: index.php");
    exit;
}


//  SUPPRIMER TÂCHE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    if ($role == 'admin') {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id=?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare(
            "DELETE FROM tasks WHERE id=? AND user_id=?"
        );
        $stmt->execute([$id, $user_id]);
    }

    header("Location: index.php");
    exit;
}
