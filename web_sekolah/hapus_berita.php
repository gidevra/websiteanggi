<?php
require 'db.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php?page=berita");
