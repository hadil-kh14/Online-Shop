<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre ?? 'Boutique') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    // La navbar de Nour : on l'inclut seulement si elle existe déjà
    $navbar = __DIR__ . '/../partials/navbar.php';
    if (file_exists($navbar)) include $navbar;
    ?>

    <main class="container my-4">
        <?= $content ?>   <!-- ici s'affiche la vue -->
    </main>

    <?php
    $footer = __DIR__ . '/../partials/footer.php';
    if (file_exists($footer)) include $footer;
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>