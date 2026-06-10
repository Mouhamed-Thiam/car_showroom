<?php
$pageTitle = "Détail véhicule - AutoTeranga";
require_once 'config/database.php';
require_once 'includes/header.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = :id");
$stmt->execute([':id' => $id]);
$car = $stmt->fetch();

if(!$car) {
    echo '<div class="container mt-5"><div class="alert alert-danger">Véhicule introuvable.</div></div>';
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="containercar-detail-container py-5 mt-5">
    <div class="row g-5">
        <div class="col-lg-6 reveal">
            <img src="<?= htmlspecialchars($car['image_principale']) ?>" class="img-fluid rounded-4 shadow" alt="...">
        </div>
        <div class="col-lg-6 reveal">
            <span class="badge badge-premium mb-2"><?= htmlspecialchars($car['carburant']) ?></span>
            <h1 class="display-4 fw-bold"><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h1>
            <p class="text-muted"><?= $car['annee'] ?> • <?= number_format($car['kilometrage'], 0, ' ', ' ') ?> km</p>
            <div class="card-car-price mb-3"><?= number_format($car['prix'], 0, ',', ' ') ?> €</div>
            <p><strong>Transmission :</strong> <?= htmlspecialchars($car['transmission']) ?></p>
            <p><strong>Description :</strong><br><?= nl2br(htmlspecialchars($car['description'])) ?></p>
            <a href="contact.php?voiture=<?= urlencode($car['id']) ?>" class="btn btn-premium btn-lg mt-3">Contacter pour un essai</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>