<?php
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?error=ID étudiant non spécifié');
    exit;
}

$etudiant_id = (int)$_GET['id'];

if ($etudiant_id <= 0) {
    header('Location: index.php?error=ID étudiant invalide');
    exit;
}

$stmt = $pdo->prepare("SELECT nom, prenom FROM etudiants WHERE id = ?");
$stmt->execute([$etudiant_id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php?error=Étudiant non trouvé');
    exit;
}

$sql = "DELETE FROM etudiants WHERE id = ?";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$etudiant_id]);
    $success_msg = urlencode("L'étudiant " . $etudiant['nom'] . " " . $etudiant['prenom'] . " a été supprimé avec succès!");
    header('Location: index.php?success=' . $success_msg);
    exit;
} catch (PDOException $e) {
    $error_msg = urlencode("Erreur lors de la suppression: " . $e->getMessage());
    header('Location: index.php?error=' . $error_msg);
    exit;
}