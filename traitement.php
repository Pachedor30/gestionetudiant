<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?error=Méthode non autorisée');
    exit;
}

$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$filiere_id = isset($_POST['filiere_id']) ? (int)$_POST['filiere_id'] : 0;

$errors = [];

if (empty($nom)) {
    $errors[] = "Le nom est obligatoire";
}

if (empty($prenom)) {
    $errors[] = "Le prénom est obligatoire";
}

if ($filiere_id <= 0) {
    $errors[] = "Veuillez sélectionner une filière";
}

if ($filiere_id > 0) {
    $stmt = $pdo->prepare("SELECT id FROM filieres WHERE id = ?");
    $stmt->execute([$filiere_id]);
    if (!$stmt->fetch()) {
        $errors[] = "La filière sélectionnée n'existe pas";
    }
}

if (!empty($errors)) {
    $error_msg = urlencode(implode(', ', $errors));
    header('Location: index.php?error=' . $error_msg);
    exit;
}

$sql = "INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$nom, $prenom, $filiere_id]);
    $success_msg = urlencode("L'étudiant $nom $prenom a été ajouté avec succès!");
    header('Location: index.php?success=' . $success_msg);
    exit;
} catch (PDOException $e) {
    $error_msg = urlencode("Erreur lors de l'ajout: " . $e->getMessage());
    header('Location: index.php?error=' . $error_msg);
    exit;
}