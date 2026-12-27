<?php

/**
 * Détail d'une salle — design « Campus Salles — Émeraude & Encre ».
 *
 * @var \App\Model\Salle $salle
 * @var \Illuminate\Support\Collection $reservations
 */
$meta = st_type_salle((string) $salle->type);
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">

    <div>
        <a href="/salles" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-primary-dark transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Retour aux salles</span>
        </a>
    </div>

    <section class="bg-surface border border-outline rounded overflow-hidden shadow-sm flex flex-col">
        <div class="h-48 sm:h-64 w-full overflow-hidden bg-surface-subtle border-b border-outline">
            <img src="/assets/stitch/<?= st_e($salle->active ? $meta['image'] : 'image_6.webp') ?>" alt="Vue intérieure de <?= st_e($salle->nom) ?>" class="w-full h-full object-cover<?= $salle->active ? '' : ' grayscale opacity-75' ?>">
        </div>
        <div class="p-6 sm:p-8 flex flex-col gap-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true"><?= st_e($meta['icone']) ?></span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="font-headline text-headline-lg text-on-surface"><?= st_e($salle->nom) ?></h1>
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full <?= $salle->active ? 'bg-success-container text-on-success-container' : 'bg-danger-container text-on-danger-container' ?> font-label text-label-sm"><?= $salle->active ? '● active' : '● inactive' ?></span>
                        </div>
                        <p class="font-body text-body-md text-on-surface-muted mt-1">Fiche technique et planning des réservations à venir</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="/salles/<?= st_e($salle->id) ?>/edit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-surface text-on-surface border border-outline font-label text-label-lg shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                        <span>Modifier</span>
                    </a>
                    <?php if ($salle->active) : ?>
                        <a href="/reservations/create?salle=<?= st_e($salle->id) ?>" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg shadow-sm hover:bg-primary-dark transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                            <span>Réserver cette salle</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-6 border-t border-outline">
                <div class="bg-surface-subtle border border-outline rounded p-4">
                    <dt class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Bâtiment</dt>
                    <dd class="font-title text-title-md text-on-surface mt-1"><?= st_e($salle->batiment) ?></dd>
                </div>
                <div class="bg-surface-subtle border border-outline rounded p-4">
                    <dt class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Capacité</dt>
                    <dd class="font-title text-title-md text-on-surface tabular-nums mt-1"><?= st_e($salle->capacite) ?> places</dd>
                </div>
                <div class="bg-surface-subtle border border-outline rounded p-4">
                    <dt class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Type</dt>
                    <dd class="font-title text-title-md text-on-surface mt-1"><?= st_e($meta['libelle']) ?> (<?= st_e($salle->type) ?>)</dd>
                </div>
                <div class="bg-surface-subtle border border-outline rounded p-4">
                    <dt class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Statut</dt>
                    <dd class="mt-1"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full <?= $salle->active ? 'bg-success-container text-on-success-container' : 'bg-danger-container text-on-danger-container' ?> font-label text-label-sm"><?= $salle->active ? '● active (réservable)' : '● inactive' ?></span></dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <h2 class="font-headline text-headline-md text-on-surface">Réservations à venir</h2>
        <div class="bg-surface border border-outline rounded shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-subtle border-b border-outline">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Motif</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Responsable</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Début</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Fin</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        <?php if ($reservations->isEmpty()) : ?>
                            <tr><td colspan="5" class="px-4 py-8 text-center font-body text-body-md text-on-surface-muted">Aucune réservation pour cette salle.</td></tr>
                        <?php else : ?>
                            <?php foreach ($reservations as $reservation) : ?>
                                <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold">
                                        <a href="/reservations/<?= st_e($reservation->id) ?>" class="hover:text-primary transition-colors"><?= st_e($reservation->motif) ?></a>
                                    </td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-muted"><?= st_e($reservation->responsable) ?></td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums"><?= st_e(st_date($reservation->date_debut)) ?></td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums"><?= st_e(st_date($reservation->date_fin)) ?></td>
                                    <td class="px-4 py-3.5"><?= st_pastille_statut($reservation->annule) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</main>
