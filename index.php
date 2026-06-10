<?php
$pageTitle = "Accueil - AutoTeranga";
require_once 'config/database.php';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM voitures ORDER BY date_creation DESC LIMIT 6");
$recentCars = $stmt->fetchAll();
?>

<section class="hero-premium">
    <div class="hero-content">
        <h1>L'élégance<br>en mouvement</h1>
        <p class="hero-subtitle">Découvrez notre collection exclusive de véhicules d'exception.</p>
        <a href="cars.php" class="btn btn-premium">Explorer nos modèles →</a>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5 reveal">
        <h2 class="display-5 fw-bold">Nos dernières arrivées</h2>
        <p class="lead">Des véhicules soigneusement sélectionnés pour vous</p>
    </div>
    <div class="row g-4">
        <?php foreach($recentCars as $car): ?>
        <div class="col-md-6 col-lg-4 reveal">
            <div class="card card-car">
                <img src="<?= htmlspecialchars($car['image_principale']) ?>" class="card-img-top card-car-img" alt="...">
                <div class="card-car-body">
                    <span class="badge badge-premium"><?= ($car['prix'] > 50000) ? 'Premium' : 'Standard' ?></span>
                    <h3 class="card-car-title"><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h3>
                    <div class="card-car-price"><?= number_format($car['prix'], 0, ',', ' ') ?> €</div>
                    <a href="car-details.php?id=<?= $car['id'] ?>" class="btn btn-premium w-100 mt-2">Découvrir</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>