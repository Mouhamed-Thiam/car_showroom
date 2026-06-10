<?php
$pageTitle = "Contact - AutoTeranga";
require_once 'config/database.php';
require_once 'includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $voiture = trim($_POST['voiture'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($nom) || empty($email) || empty($message)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (nom, email, voiture, message, date_creation) VALUES (:nom, :email, :voiture, :message, NOW())");
            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':voiture' => $voiture,
                ':message' => $message
            ]);
            $success = true;
        } catch (PDOException $e) {
            $error = "Une erreur s'est produite. Veuillez réessayer.";
        }
    }
}

$carsStmt = $pdo->query("SELECT id, CONCAT(marque, ' ', modele, ' (', annee, ')') AS nom_complet FROM voitures ORDER BY marque");
$carsList = $carsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - AutoTeranga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/premium.css">
</head>
<body>

<main>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0 rounded-4">
                    <!-- Header sans bleu : fond noir avec accent doré -->
                    <div class="card-header bg-dark text-white border-0 rounded-top-4">
                        <h2 class="h4 mb-0"><i></i>Contactez-nous</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($success): ?>
                            <div class="alert alert-success rounded-4">
                                <i class="bi bi-check-circle-fill me-2"></i> Votre message a été envoyé. Nous vous répondrons rapidement.
                            </div>
                        <?php elseif ($error): ?>
                            <div class="alert alert-danger rounded-4">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nom" class="form-label fw-semibold">Nom complet *</label>
                                <input type="text" id="nom" name="nom" class="form-control form-control-premium" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email *</label>
                                <input type="email" id="email" name="email" class="form-control form-control-premium" required>
                            </div>
                            <div class="mb-3">
                                <label for="voiture" class="form-label fw-semibold">Voiture concernée (optionnel)</label>
                                <select class="form-select form-control-premium" id="voiture" name="voiture">
                                    <option value="">-- Sélectionnez une voiture --</option>
                                    <?php foreach ($carsList as $car): ?>
                                        <option value="<?= htmlspecialchars($car['nom_complet']) ?>"><?= htmlspecialchars($car['nom_complet']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label fw-semibold">Message *</label>
                                <textarea class="form-control form-control-premium" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-premium w-100 py-2 fw-semibold">
                                <i class="bi bi-send me-2"></i>Envoyer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/ui-premium.js"></script>
</body>
</html>