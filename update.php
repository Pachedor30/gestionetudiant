<?php
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?error=ID étudiant non spécifié');
    exit;
}

$etudiant_id = (int)$_GET['id'];

$stmt = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmt->fetchAll();

$sql = "SELECT e.id, e.nom, e.prenom, e.filiere_id, f.nom as filiere_nom 
        FROM etudiants e 
        INNER JOIN filieres f ON e.filiere_id = f.id 
        WHERE e.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$etudiant_id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php?error=Étudiant non trouvé');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    
    if (empty($errors)) {
        $sql = "UPDATE etudiants SET nom = ?, prenom = ?, filiere_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([$nom, $prenom, $filiere_id, $etudiant_id]);
            $success_msg = urlencode("L'étudiant a été modifié avec succès!");
            header('Location: index.php?success=' . $success_msg);
            exit;
        } catch (PDOException $e) {
            $error_msg = urlencode("Erreur lors de la modification: " . $e->getMessage());
            header('Location: index.php?error=' . $error_msg);
            exit;
        }
    } else {
        $error_msg = urlencode(implode(', ', $errors));
        header('Location: index.php?error=' . $error_msg);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant - Gestion Étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Modifier un etudiant</h1>
        </header>

        <main>
            <section class="form-section">
                <a href="index.php" class="btn btn-back">Retour</a>
                
                <form id="updateForm" method="POST">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" required 
                               value="<?= htmlspecialchars($etudiant['nom']) ?>"
                               placeholder="Entrez le nom">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" required 
                               value="<?= htmlspecialchars($etudiant['prenom']) ?>"
                               placeholder="Entrez le prénom">
                    </div>
                    <div class="form-group">
                        <label for="filiere_id">Filière</label>
                        <select id="filiere_id" name="filiere_id" required>
                            <option value="">Sélectionner une filière</option>
                            <?php foreach ($filieres as $filiere): ?>
                            <option value="<?= $filiere['id'] ?>" 
                                    <?= ($filiere['id'] == $etudiant['filiere_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($filiere['nom']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            Enregistrer les modifications
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </section>
        </main>

        <footer>
            <p>© 2026 - Gestion Étudiants</p>
        </footer>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>