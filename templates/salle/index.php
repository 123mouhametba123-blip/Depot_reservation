<?php

/**
 * Liste des salles — design « Campus Salles », mode visiteur inclus.
 *
 * @var list<\App\Model\Salle> $salles
 * @var bool $isAuthenticated
 * @var string|null $userRole
 */
$isAuthenticated = $_SESSION['authenticated'] ?? false;
$userRole = $_SESSION['user_role'] ?? null;
$capaciteTotale = array_sum(array_map(static fn ($salle): int => (int) $salle->capacite, $salles));
$types = ['cours', 'informatique', 'laboratoire', 'amphitheatre', 'reunion'];
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-on-surface">Salles universitaires</h1>
            <p class="font-body text-body-md text-on-background mt-1"><?= st_e(count($salles)) ?> salles enregistrées · <?= st_e($capaciteTotale) ?> places au total</p>
        </div>

        <!-- Bouton "Ajouter salle" visible uniquement aux utilisateurs authentifiés -->
        <?php if ($isAuthenticated && $userRole === 'admin') : ?>
            <a href="/salles/create" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg shadow-sm hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-self-start sm:self-auto">+ Ajouter une salle</a>
        <?php else : ?>
            <!-- Visiteur : lien vers se connecter -->
            <span class="text-on-surface-muted font-label text-label-lg">+ Ajouter une salle</span>
        <?php endif; ?>
    </div>

    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrer par type de salle">
        <button type="button" data-filter="tous" class="filter-chip px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label text-label-sm transition-colors duration-state-change">Toutes (<?= st_e(count($salles)) ?>)</button>
        <?php foreach ($types as $type) : ?>
            <?php $meta = st_type_salle($type); ?>
            <button type="button" data-filter="<?= st_e($type) ?>" class="filter-chip px-3.5 py-1.5 rounded-full bg-surface border border-outline text-on-surface-muted hover:text-on-surface font-label text-label-sm transition-colors duration-state-change"><?= st_e($meta['libelle']) ?></button>
        <?php endforeach; ?>
    </div>

    <section aria-label="Catalogue des salles" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        <?php if ($salles === []) : ?>
            <p class="col-span-full bg-surface border border-outline rounded p-8 text-center font-body text-body-md text-on-surface-muted">Aucune salle enregistrée pour le moment.</p>
        <?php else : ?>
            <?php foreach ($salles as $salle) : ?>
                <?php $meta = st_type_salle((string) $salle->type); ?>
                <article data-room-type="<?= st_e($salle->type) ?>" class="h-full bg-surface border border-outline rounded overflow-hidden shadow-sm flex flex-col hover:border-primary transition-colors duration-state-change">
                    <div class="aspect-[16/9] w-full overflow-hidden bg-surface-subtle">
                        <img src="/assets/stitch/<?= st_e($salle->active ? $meta['image'] : 'image_6.webp') ?>" alt="<?= st_e($salle->nom) ?>" class="w-full h-full object-cover<?= $salle->active ? '' : ' grayscale opacity-75' ?>">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <header class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined" aria-hidden="true"><?= st_e($meta['icone']) ?></span>
                                </div>
                                <div>
                                    <h2 class="font-title text-title-md text-on-surface"><?= st_e($salle->nom) ?></h2>
                                    <p class="font-body text-body-sm text-on-surface-muted"><?= st_e($salle->batiment) ?></p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full <?= $salle->active ? 'bg-success-container text-on-success-container' : 'bg-danger-container text-on-danger-container' ?> font-label text-label-sm shrink-0"><?= $salle->active ? '● active' : '● inactive' ?></span>
                        </header>
                        <div class="flex items-center justify-between pt-3 border-t border-outline">
                            <span class="font-body text-body-sm text-on-surface font-semibold tabular-nums"><?= st_e($salle->capacite) ?> places</span>
                            <span class="font-label text-label-sm text-on-surface-muted"><?= st_e($salle->type) ?></span>
                        </div>
                        <footer class="flex items-center gap-2 pt-1">
                            <a href="/salles/<?= st_e($salle->id) ?>" class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded bg-surface border border-outline text-on-surface font-label text-label-sm hover:bg-surface-subtle transition-colors duration-state-change">Détail</a>
                            <!-- Formulaire de réservation visible uniquement si salle active + utilisateur authentifié -->
                            <?php if ($salle->active && $isAuthenticated) : ?>
                                <a href="/reservations/create?salle=<?= st_e($salle->id)" class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded bg-primary text-on-primary font-label text-label-sm hover:bg-primary-dark transition-colors duration-state-change">Réserver</a>
                            <?php elseif (!$salle->active) : ?>
                                <span class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded bg-surface-subtle text-on-surface-muted font-label text-label-sm">Indisponible</span>
                            <?php else : ?>
                                <!-- Visiteur : lien vers se connecter -->
                                <a href="/connexion" class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded bg-surface text-on-surface border border-outline font-label text-label-sm hover:bg-surface-subtle transition-colors duration-state-change">Se connecter pour réserver</a>
                            <?php endif; ?>
                        </footer>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <script>
        const chips = document.querySelectorAll('.filter-chip');
        const articles = document.querySelectorAll('[data-room-type]');
        chips.forEach(chip => chip.addEventListener('click', () => {
            const filtre = chip.dataset.filter;
            chips.forEach(c => {
                const actif = c === chip;
                c.className = 'filter-chip px-3.5 py-1.5 rounded-full font-label text-label-sm transition-colors duration-state-change ' +
                    (actif ? 'bg-primary text-on-primary' : 'bg-surface border border-outline text-on-surface-muted hover:text-on-surface');
            });
            articles.forEach(a => { a.hidden = filtre !== 'tous' && a.dataset.roomType !== filtre; });
        }));
    </script>

</main>
