<?php
// Script de migration - À exécuter une seule fois puis supprimer
include 'components/connect.php';

$results = [];

try {
    // Créer la table categories
    $conn->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` int(100) NOT NULL AUTO_INCREMENT,
        `name` varchar(100) NOT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $results[] = "✅ Table 'categories' créée (ou déjà existante).";

    // Insérer les catégories de base
    $default_categories = ['Parfums', 'Diffuseurs maison', 'Diffuseurs voiture', 'Lunettes de lecture'];
    foreach ($default_categories as $cat) {
        $stmt = $conn->prepare("INSERT IGNORE INTO `categories` (`name`) VALUES (?)");
        $stmt->execute([$cat]);
    }
    $results[] = "✅ Catégories de base insérées.";

    // Récupérer et afficher les catégories présentes
    $show = $conn->query("SELECT * FROM `categories` ORDER BY name");
    $cats = $show->fetchAll(PDO::FETCH_ASSOC);
    $results[] = "📋 Catégories en base : " . implode(', ', array_column($cats, 'name'));

} catch (Exception $e) {
    $results[] = "❌ Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Migration DaSheNi</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 50px auto; padding: 2rem; background: #f9f9f9; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { color: #1f110c; }
        p { font-size: 1rem; line-height: 1.8; }
        .btn { display: inline-block; margin-top: 1rem; padding: .8rem 2rem; background: #d4af37; color: white; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .danger { background: #c0392b; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🔧 Migration DaSheNi — Table Catégories</h2>
        <?php foreach ($results as $r): ?>
            <p><?= $r ?></p>
        <?php endforeach; ?>
        <hr>
        <p>✅ Migration terminée ! Vous pouvez maintenant supprimer ce fichier.</p>
        <a href="admin/products.php" class="btn">Aller aux Produits</a>
        <a href="migrate_categories.php?delete=1" class="btn danger" onclick="return confirm('Supprimer ce fichier de migration ?')">Supprimer ce fichier</a>
    </div>
</body>
</html>
<?php
// Auto-suppression si demandé
if (isset($_GET['delete'])) {
    unlink(__FILE__);
    echo "<script>alert('Fichier supprimé.'); window.location='admin/products.php';</script>";
}
?>
