<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmt->fetchAll();

$sql = "SELECT e.id, e.nom, e.prenom, f.nom as filiere_nom, f.id as filiere_id 
        FROM etudiants e 
        INNER JOIN filieres f ON e.filiere_id = f.id 
        ORDER BY e.nom";
$stmt = $pdo->query($sql);
$etudiants = $stmt->fetchAll();

$message = '';
$type_message = '';

if (isset($_GET['success'])) {
    $message = htmlspecialchars($_GET['success']);
    $type_message = 'success';
} elseif (isset($_GET['error'])) {
    $message = htmlspecialchars($_GET['error']);
    $type_message = 'error';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Gestion des Etudiants</h1>
        </header>

        <?php if ($message): ?>
        <div class="alert alert-<?= $type_message ?>">
            <?= $message ?>
        </div>
        <?php endif; ?>

        <main>
            <section class="form-section">
                <h2>Ajouter un etudiant</h2>
                <form id="etudiantForm" action="traitement.php" method="POST">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" required 
                               placeholder="Entrez le nom">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" required 
                               placeholder="Entrez le prénom">
                    </div>
                    <div class="form-group">
                        <label for="filiere_id">Filière</label>
                        <select id="filiere_id" name="filiere_id" required>
                            <option value="">Sélectionner une filière</option>
                            <?php foreach ($filieres as $filiere): ?>
                            <option value="<?= $filiere['id'] ?>">
                                <?= htmlspecialchars($filiere['nom']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Ajouter l'étudiant
                    </button>
                </form>
            </section>

            <section class="list-section">
                <div class="list-header">
                    <h2>Liste des etudiants</h2>
                    <div class="search-box">
                        <input type="text" id="searchInput" 
                               placeholder="Rechercher...">
                    </div>
                </div>
                
                <div class="filter-box">
                    <label for="filterFiliere">Filtrer par filière :</label>
                    <select id="filterFiliere">
                        <option value="">Toutes les filières</option>
                        <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>">
                            <?= htmlspecialchars($filiere['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <table id="etudiantsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Filière</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($etudiants)): ?>
                        <tr>
                            <td colspan="5" class="empty-row">
                                Aucun étudiant trouvé
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($etudiants as $etudiant): ?>
                        <tr data-filiere="<?= $etudiant['filiere_id'] ?>">
                            <td><?= $etudiant['id'] ?></td>
                            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                            <td>
                                <span class="filiere-badge">
                                    <?= htmlspecialchars($etudiant['filiere_nom']) ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="update.php?id=<?= $etudiant['id'] ?>" 
                                   class="btn btn-edit">Modifier</a>
                                <a href="delete.php?id=<?= $etudiant['id'] ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirmDelete(<?= $etudiant['id'] ?>, '<?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?>')">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>

        <footer>
            <p>© 2026 - Gestion Étudiants | Créé par HADEOU Pachedor | Etudiant en SIL2</p>
        </footer>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>