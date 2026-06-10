<?php
$pageTitle = "Nos véhicules - AutoTeranga";
require_once 'config/database.php';
require_once 'includes/header.php';

// Récupération des filtres
$marque = $_GET['marque'] ?? '';
$prix_max = $_GET['prix_max'] ?? '';
$carburant = $_GET['carburant'] ?? '';

// Construction requête avec filtres (SÉCURITÉ : requête préparée)
$sql = "SELECT * FROM voitures WHERE 1=1";
$params = [];
if(!empty($marque)) { 
    $sql .= " AND marque = :marque"; 
    $params[':marque'] = $marque; 
}
if(!empty($prix_max) && is_numeric($prix_max)) { 
    $sql .= " AND prix <= :prix_max"; 
    $params[':prix_max'] = $prix_max; 
}
if(!empty($carburant)) { 
    $sql .= " AND carburant = :carburant"; 
    $params[':carburant'] = $carburant; 
}
$sql .= " ORDER BY date_creation DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Récupérer les marques distinctes
$marquesStmt = $pdo->query("SELECT DISTINCT marque FROM voitures ORDER BY marque");
$marques = $marquesStmt->fetchAll();
$carburants = ['Essence', 'Diesel', 'Électrique', 'Hybride'];
?>

<!-- ========== SECTION HERO (mini hero pour page catalogue) ========== -->
<section class="hero-catalogue">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold reveal">Notre collection</h1>
        <p class="lead reveal">Filtrez et trouvez la voiture de vos rêves</p>
    </div>
</section>

<div class="container py-5">
    <!-- Filtres premium -->
    <div class="card shadow-sm border-0 rounded-4 p-4 mb-5 reveal">
        <form method="GET" class="row g-4">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Marque</label>
                <select name="marque" class="form-select form-control-premium">
                    <option value="">Toutes</option>
                    <?php foreach($marques as $m): ?>
                        <option value="<?= htmlspecialchars($m['marque']) ?>" <?= $marque == $m['marque'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['marque']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Prix max (€)</label>
                <input type="number" name="prix_max" class="form-control form-control-premium" 
                       value="<?= htmlspecialchars($prix_max) ?>" placeholder="Ex: 50000">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Carburant</label>
                <select name="carburant" class="form-select form-control-premium">
                    <option value="">Tous</option>
                    <?php foreach($carburants as $c): ?>
                        <option value="<?= $c ?>" <?= $carburant == $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-premium flex-grow-1">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>
                <a href="cars.php" class="btn btn-outline-secondary flex-grow-1">
                    <i class="bi bi-arrow-repeat"></i> Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Résultats : cartes premium -->
    <div class="row g-4">
        <?php if(count($cars) > 0): ?>
            <?php foreach($cars as $car): ?>
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="card card-car">
                        <img src="<?= htmlspecialchars($car['image_principale']) ?>" 
                             class="card-img-top card-car-img" 
                             alt="<?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?>">
                        <div class="card-car-body">
                            <!-- Badge dynamique -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge badge-premium">
                                    <?php 
                                        if($car['carburant'] == 'Électrique') echo '⚡ Électrique';
                                        elseif($car['prix'] > 60000) echo '⭐ Luxe';
                                        else echo '✓ Disponible';
                                    ?>
                                </span>
                                <span class="text-muted small"><?= $car['annee'] ?></span>
                            </div>
                            <h3 class="card-car-title"><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h3>
                            <div class="card-car-price"><?= number_format($car['prix'], 0, ',', ' ') ?> €</div>
                            <div class="d-flex justify-content-between text-muted small mt-2">
                                <span><i class="bi bi-speedometer2"></i> <?= number_format($car['kilometrage'], 0, ' ', ' ') ?> km</span>
                                <span><i class="bi bi-fuel-pump"></i> <?= htmlspecialchars($car['carburant']) ?></span>
                            </div>
                            <a href="car-details.php?id=<?= $car['id'] ?>" class="btn btn-premium w-100 mt-3">
                                Découvrir <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center py-5">
                    <i class="bi bi-emoji-frown fs-1"></i>
                    <p class="mt-3">Aucun véhicule ne correspond à vos critères.</p>
                    <a href="cars.php" class="btn btn-premium mt-2">Voir tous les modèles</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>