<?php
session_start();
require 'db.php';

// admin uniquement
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// ➕ AJOUT UTILISATEUR
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = sha1($_POST['password']);
    $role = $_POST['role'];

    $stmt = $pdo->prepare(
        "INSERT INTO users(username, password, role)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$username, $password, $role]);

    header("Location: users.php");
    exit;
}

// ❌ SUPPRESSION UTILISATEUR
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);

    header("Location: users.php");
    exit;
}
