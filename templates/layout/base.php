<?php

/**
 * Gabarit principal du site — design « Campus Salles — Émeraude & Encre ».
 *
 * @var string $contenu
 * @var string $titre
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// État d'authentification
$isAuthenticated = $_SESSION['authenticated'] ?? false;
$userRole = $_SESSION['user_role'] ?? null;
$userName = $_SESSION['user_name'] ?? null;

$succes = $_SESSION['succes'] ?? null;
unset($_SESSION['succes']);

$pageActuelle = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';

$estActive = static function (string $racine) use ($pageActuelle): string {
    if ($racine === '/') {
        return $pageActuelle === '/' ? 'bg-on-primary/15 text-on-primary' : 'text-on-primary/85 hover:text-on-primary hover:bg-on-primary/10';
    }
    return str_starts_with($pageActuelle, $racine)
        ? 'bg-on-primary/15 text-on-primary'
        : 'text-on-primary/85 hover:text-on-primary hover:bg-on-primary/10';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= st_e($titre) ?> — Réservation de salles</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&amp;family=Instrument+Sans:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <link rel="stylesheet" href="/assets/stitch.css">
    <style>.material-symbols-outlined { display:inline-block; width:1em; height:1em; line-height:1 !important; box-sizing:content-box; overflow:hidden; white-space:nowrap; direction:ltr; vertical-align:middle; } [hidden] { display:none !important; }</style>
</head>
<body class="min-h-screen flex flex-col bg-background text-on-background font-body antialiased">

<header class="sticky top-0 z-40 bg-gradient-to-r from-nav-start to-nav-end text-on-primary shadow-sm">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-2.5 font-headline text-title-md text-on-primary shrink-0">
            <span aria-hidden="true">🏫</span>
            <span>Réservation de salles</span>
        </a>

        <nav aria-label="Navigation principale" class="hidden md:flex items-center gap-1">
            <a href="/" aria-current="<?= $pageActuelle === '/' ? 'page' : 'false' ?>" class="px-3.5 py-2 rounded font-label text-label-lg transition-colors duration-state-change <?= $estActive('/') ?>">Accueil</a>
            <a href="/salles" class="px-3.5 py-2 rounded font-label text-label-lg transition-colors duration-state-change <?= $estActive('/salles') ?>">Salles</a>
            <a href="/reservations" class="px-3.5 py-2 rounded font-label text-label-lg transition-colors duration-state-change <?= $estActive('/reservations') ?>">Réservations</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="/reservations/create" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-surface text-primary hover:bg-primary-container font-label text-label-lg shadow-sm transition-colors duration-state-change">+ Réserver</a>

            <!-- Liens d'auth selon l'état de connexion -->
            <?php if ($isAuthenticated) : ?>
                <div class="hidden md:items-center gap-2">
                    <span class="font-label text-label-lg text-on-surface">Bonjour, <?= st_e($userName) ?></span>
                    <a href="/deconnexion" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface text-on-surface border border-outline font-label text-label-sm shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">Déconnexion</a>
                </div>
            <?php else : ?>
                <div class="hidden md:items-center gap-2">
                    <a href="/connexion" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface text-on-surface border border-outline font-label text-label-sm shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">Connexion</a>
                    <a href="/inscription" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface text-on-surface border border-outline font-label text-label-sm shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">Inscription</a>
                </div>
            <?php endif; ?>
            <button type="button" id="mobile-menu-btn" aria-label="Ouvrir le menu" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-on-primary/10 text-on-primary hover:bg-on-primary/20">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" hidden class="md:hidden border-t border-on-primary/15 bg-nav-start px-4 py-3 flex flex-col gap-1">
        <a href="/" class="px-3 py-2 rounded font-label text-label-lg <?= $estActive('/') ?>">Accueil</a>
        <a href="/salles" class="px-3 py-2 rounded font-label text-label-lg <?= $estActive('/salles') ?>">Salles</a>
        <a href="/reservations" class="px-3 py-2 rounded font-label text-label-lg <?= $estActive('/reservations') ?>">Réservations</a>
    </div>
</header>

<main class="flex-1 w-full">
    <?php if ($succes !== null) : ?>
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-6">
            <div role="status" class="flex items-start gap-3 p-4 rounded bg-success-container border border-success text-on-success-container">
                <span class="material-symbols-outlined shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                <p class="font-body text-body-md"><?= st_e($succes) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?= $contenu ?>
</main>

<footer class="border-t border-outline bg-surface py-5 mt-auto">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-on-surface-muted font-body text-body-sm">
        <span>Université — Espace de réservation de salles (accès direct)</span>
        <span>Architecture PHP OOP / MVC</span>
    </div>
</footer>

<script>
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (btn && menu) {
        btn.addEventListener('click', () => {
            const isHidden = menu.hasAttribute('hidden');
            if (isHidden) {
                menu.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                menu.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    }
</script>
</body>
</html>
