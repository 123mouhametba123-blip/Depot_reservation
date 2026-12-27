<?php

/**
 * Tableau de bord — design « Campus Salles — Émeraude & Encre ».
 *
 * @var int $nbSalles
 * @var int $nbReservations
 * @var int $nbSallesActives
 * @var int $capaciteTotale
 * @var list<\App\Model\Reservation> $prochaines
 */
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 flex flex-col gap-8">

    <section class="bg-surface border border-outline rounded p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="flex flex-col gap-3 max-w-2xl">
                <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Accès direct · Campus universitaire</span>
                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface text-balance">Bienvenue sur votre espace de réservation de salles</h1>
                <p class="font-body text-body-md text-on-surface-muted text-pretty">Consultez la disponibilité des amphithéâtres, salles de cours, laboratoires et salles informatiques du campus, et planifiez vos créneaux en accès direct.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="/salles" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg shadow-sm hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">meeting_room</span>
                    <span>Explorer les salles</span>
                </a>
                <a href="/reservations" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-surface text-on-surface border border-outline-strong font-label text-label-lg shadow-sm hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                    <span>Voir les réservations</span>
                </a>
            </div>
        </div>

        <aside aria-label="État du parc" class="lg:col-span-5 bg-surface-subtle border border-outline rounded overflow-hidden flex flex-col">
            <div class="aspect-[16/9] w-full overflow-hidden bg-primary-container">
                <img src="/assets/stitch/atrium.webp" alt="Atrium lumineux du campus universitaire" class="w-full h-full object-cover">
            </div>
            <div class="p-5 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">État du campus</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">● opérationnel</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-surface border border-outline rounded p-3">
                        <span class="font-label text-label-sm text-on-surface-muted">Salles actives</span>
                        <p class="font-headline text-headline-md text-on-surface tabular-nums mt-0.5"><?= st_e($nbSallesActives) ?> / <?= st_e($nbSalles) ?></p>
                    </div>
                    <div class="bg-surface border border-outline rounded p-3">
                        <span class="font-label text-label-sm text-on-surface-muted">Durée max.</span>
                        <p class="font-headline text-headline-md text-on-surface tabular-nums mt-0.5">4 h 00</p>
                    </div>
                </div>
                <p class="font-body text-body-sm text-on-surface-muted">Réservation directe sans connexion · Détection automatique des conflits horaires.</p>
            </div>
        </aside>
    </section>

    <section aria-label="Statistiques générales" class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
        <article class="h-full bg-surface border border-outline rounded p-6 shadow-sm flex flex-col justify-between gap-4">
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Réservations planifiées</h2>
                    <p class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface tabular-nums mt-2"><?= st_e($nbReservations) ?></p>
                </div>
                <div class="w-12 h-12 rounded bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
                </div>
            </header>
            <div class="pt-3 border-t border-outline flex items-center justify-between gap-2">
                <p class="font-body text-body-sm text-on-surface-muted">Créneaux enregistrés sur le campus</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">✔ à jour</span>
            </div>
        </article>

        <article class="h-full bg-surface border border-outline rounded p-6 shadow-sm flex flex-col justify-between gap-4">
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Salles enregistrées</h2>
                    <p class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface tabular-nums mt-2"><?= st_e($nbSalles) ?> <?= $nbSalles > 1 ? 'salles' : 'salle' ?></p>
                </div>
                <div class="w-12 h-12 rounded bg-accent-container text-on-accent-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">apartment</span>
                </div>
            </header>
            <div class="pt-3 border-t border-outline flex items-center justify-between gap-2">
                <p class="font-body text-body-sm text-on-surface-muted">Capacité totale d'accueil</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums"><?= st_e($capaciteTotale) ?> places</span>
            </div>
        </article>
    </section>

    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-headline text-headline-md text-on-surface">Prochaines réservations</h2>
            <a href="/reservations" class="font-label text-label-lg text-primary hover:text-primary-dark transition-colors duration-state-change">Tout voir →</a>
        </div>

        <div class="bg-surface border border-outline rounded shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-subtle border-b border-outline">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Motif</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Salle</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Responsable</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Créneau</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        <?php if ($prochaines === []) : ?>
                            <tr><td colspan="5" class="px-4 py-8 text-center font-body text-body-md text-on-surface-muted">Aucune réservation enregistrée pour le moment.</td></tr>
                        <?php else : ?>
                            <?php foreach ($prochaines as $reservation) : ?>
                                <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold">
                                        <a href="/reservations/<?= st_e($reservation->id) ?>" class="hover:text-primary transition-colors"><?= st_e($reservation->motif) ?></a>
                                    </td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface"><?= st_e($reservation->salle?->nom ?? 'Salle supprimée') ?></td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-muted"><?= st_e($reservation->responsable) ?></td>
                                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums"><?= st_e(st_date($reservation->date_debut, 'd/m/Y')) ?> · <?= st_e(st_date($reservation->date_debut, 'H:i')) ?>–<?= st_e(st_date($reservation->date_fin, 'H:i')) ?></td>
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
