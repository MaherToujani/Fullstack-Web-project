<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

$projets = [];
$error_message = '';

try {
    $current_date = date('Y-m-d');
    $sql = "SELECT p.id_projet, p.titre, p.description, p.date_limite,
                   p.montant_total_a_collecter, p.montant_total_collecte, p.image_path,
                   r.nom_association
            FROM projet p
            JOIN responsable_association r ON p.id_responsable_association = r.id_reponsable
            WHERE p.date_limite >= :current_date
            AND p.montant_total_collecte < p.montant_total_a_collecter
            ORDER BY p.date_limite ASC
            LIMIT 6";

    $stmt = $dbco->prepare($sql);
    $stmt->bindParam(':current_date', $current_date);
    $stmt->execute();
    $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_message = "Erreur lors de la récupération des projets : " . $e->getMessage();
}
$hero_image = '/helphub/assets/images/hero_community.jpg';
$placeholder_image = '/helphub/assets/images/project_placeholder.png'; 
?>

<div class="hero-section text-center text-white mb-5" style="background-image: url('<?php echo $hero_image; ?>');">
    <div class="hero-overlay">
        <h1 class="display-4">Bienvenue sur HelpHub</h1>
        <p class="lead">Votre plateforme de confiance pour soutenir les associations caritatives en Tunisie et ailleurs.</p>
        <p>Ensemble, faisons la différence, un don à la fois.</p>
        <a href="#projets-recents" class="btn btn-light btn-lg mt-3">Voir les projets</a>
        <a href="register_donor.php" class="btn btn-warning btn-lg mt-3 ms-2">Devenir Donateur</a>
    </div>
</div>

<section id="projets-recents" class="mb-5">
    <h2 class="text-center mb-4">Projets Ayant Besoin de Votre Soutien</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php elseif (empty($projets)): ?>
        <div class="alert alert-info text-center">Aucun projet n'a besoin de financement pour le moment. Revenez bientôt !</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($projets as $projet):
                $montant_restant = max(0, $projet['montant_total_a_collecter'] - $projet['montant_total_collecte']);
                $pourcentage = ($projet['montant_total_a_collecter'] > 0)
                               ? min(100, ($projet['montant_total_collecte'] / $projet['montant_total_a_collecter']) * 100)
                               : 0;
                $progress_color = $pourcentage >= 100 ? 'bg-success' : ($pourcentage > 70 ? 'bg-info' : ($pourcentage > 30 ? 'bg-warning' : 'bg-danger'));

                $image_web_path = $placeholder_image; 
                if (!empty($projet['image_path'])) {
                     $project_image_relative = str_replace(['../', '..\\'], '', $projet['image_path']);
                     $potential_path = $_SERVER['DOCUMENT_ROOT'] . '/helphub/' . $project_image_relative;
                     if (file_exists($potential_path)) {
                         $image_web_path = '/helphub/' . $project_image_relative;
                     }
                }

            ?>
                <div class="col">
                    <div class="card h-100 shadow-sm project-card">
                        <img src="<?php echo htmlspecialchars($image_web_path); ?>" class="card-img-top project-card-img" alt="Image pour <?php echo htmlspecialchars($projet['titre']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($projet['titre']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($projet['nom_association']); ?></h6>
                            <p class="card-text description-snippet"><?php echo htmlspecialchars(substr($projet['description'], 0, 100)) . (strlen($projet['description']) > 100 ? '...' : ''); ?></p>

                            <div class="mt-auto"> <div class="d-flex justify-content-between mb-1">
                                    <small>Collecté: <?php echo number_format($projet['montant_total_collecte'], 0, ',', ' '); ?> €</small>
                                    <small>Objectif: <?php echo number_format($projet['montant_total_a_collecter'], 0, ',', ' '); ?> €</small>
                                </div>
                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar <?php echo $progress_color; ?>" role="progressbar" style="width: <?php echo $pourcentage; ?>%;" aria-valuenow="<?php echo $pourcentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <a href="/helphub/donor/view_project.php?id=<?php echo $projet['id_projet']; ?>" class="btn btn-primary btn-sm w-100 stretched-link">Voir & Donner</a>
                            </div>
                        </div>
                         <div class="card-footer text-muted">
                            <small>Date limite: <?php echo htmlspecialchars(date('d/m/Y', strtotime($projet['date_limite']))); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<div class="text-center my-4">
    <a href="/helphub/login_page.php" class="btn btn-outline-primary">Connexion</a>
    <a href="/helphub/register_association.php" class="btn btn-outline-secondary">Inscrire mon Association</a>
</div>


<?php
require_once 'includes/footer.php';
?>
