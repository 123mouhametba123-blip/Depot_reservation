<?php

/**
 * Liste des réservations — design « Campus Salles », mode visiteur inclus.
 *
 * @var list<\App\Model\Reservation> $reservations
 * @var list<\App\Model\Salle> $salles
 * @var int|false|null $salleFiltre
 * @var bool $isAuthenticated
 * @var string|null $userRole
 */
$isAuthenticated = $_SESSION['authenticated'] ?? false;
$userRole = $_SESSION['user_role'] ?? null;
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-on-surface">Liste des réservations</h1>
            <p class="font-body text-body-md text-on-background mt-1">Consultez, filtrez ou annulez les réservations enregistrées.</p>
        </div>

        <!-- Filtre visible uniquement aux utilisateurs authentifiés -->
        <?php if ($isAuthenticated) : ?>
            <form method="get" action="/reservations" class="flex flex-wrap items-end gap-3 bg-surface border border-outline rounded p-3 shadow-sm">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-on-surface-muted">Salle</span>
                    <select name="salle" class="rounded border border-outline-strong bg-surface px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none min-w-52">
                        <option value="">Toutes les salles</option>
                        <?php foreach ($salles as $salle) : ?>
                            <option value="<?= st_e($salle->id) ?>"<?= (string) $salleFiltre === (string) $salle->id ? ' selected' : '' ?>><?= st_e($salle->nom) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors duration-state-change">Filtrer</button>
            </form>
        <?php else : ?>
            <!-- Visiteur : indication que le filtre nécessite une connexion -->
            <p class="font-body text-body-sm text-on-surface-muted mt-2">Filtres avancés disponibles pour les utilisateurs connectés.</p>
        <?php endif; ?>
    </div>

    <div class="bg-surface border border-outline rounded shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-subtle border-b border-outline">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Motif</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Salle</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Responsable</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Début</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Fin</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Statut</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-sm text-on-surface-muted uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    <?php if ($reservations === []) : ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center font-body text-body-md text-on-surface-muted">Aucune réservation enregistrée pour ce filtre.</td></tr>
                    <?php else : ?>
                        <?php foreach ($reservations as $reservation) : ?>
                            <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold"><?= st_e($reservation->motif) ?></td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface"><?= st_e($reservation->salle?->nom ?? '—') ?></td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface-muted"><?= st_e($reservation->responsable) ?></td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums"><?= st_e(st_date($reservation->date_debut)) ?></td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums"><?= st_e(st_date($reservation->date_fin)) ?></td>
                                <td class="px-4 py-3.5"><?= st_pastille_statut($reservation->annule) ?></td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="/reservations/<?= st_e($reservation->id) ?>" class="px-2.5 py-1 rounded bg-surface border border-outline text-primary font-label text-label-sm hover:bg-surface-subtle">Détail</a>
                                        <!-- Bouton Annuler visible uniquement si la réservation n'est pas déjà annulée + utilisateur authentifié -->
                                        <?php if (!$reservation->annule && $isAuthenticated) : ?>
                                            <button type="button" data-cancel-id="<?= st_e($reservation->id) ?>" class="cancel-btn px-2.5 py-1 rounded bg-danger-container text-on-danger-container font-label text-label-sm hover:bg-danger hover:text-on-danger transition-colors duration-state-change">Annuler</button>
                                        <?php elseif (!$reservation->annule && !$isAuthenticated) : ?>
                                            <!-- Visiteur : afficher un message -->
                                            <span class="px-2.5 py-1 rounded bg-surface text-on-surface-muted font-label text-label-sm">Réserver pour annuler</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="confirm-modal" hidden role="dialog" aria-modal="true" aria-labelledby="confirm-title" class="fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-outline rounded p-6 max-w-md w-full shadow-lg flex flex-col gap-4">
            <h2 id="confirm-title" class="font-headline text-headline-md text-on-surface">Confirmer l'annulation</h2>
            <p class="font-body text-body-md text-on-surface-muted">Voulez-vous vraiment annuler cette réservation ? Le créneau redeviendra immédiatement disponible.</p>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" id="confirm-no" class="px-4 py-2 rounded bg-surface border border-outline text-on-surface font-label text-label-lg hover:bg-surface-subtle">Garder</button>
                <form method="post" id="confirm-form" action="">
                    <button type="submit" class="px-4 py-2 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90">Confirmer l'annulation</button>
                </form>
            </div>
        </div>
    </div>

    <div id="confirm-modal" hidden role="dialog" aria-modal="true" aria-labelledby="confirm-title" class="fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-outline rounded p-6 max-w-md w-full shadow-lg flex flex-col gap-4">
            <h2 id="confirm-title" class="font-headline text-headline-md text-on-surface">Confirmer l'annulation</h2>
            <p class="font-body text-body-md text-on-surface-muted">Voulez-vous vraiment annuler cette réservation ? Le créneau redeviendra immédiatement disponible.</p>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" id="confirm-no" class="px-4 py-2 rounded bg-surface border border-outline text-on-surface font-label text-label-lg hover:bg-surface-subtle">Garder</button>
                <form method="post" id="confirm-form" action="">
                    <button type="submit" class="px-4 py-2 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90">Confirmer l'annulation</button>
                </form>
            </div>
        </div>
    </div>

</main>

<script>
    const modal = document.getElementById('confirm-modal');
    const form = document.getElementById('confirm-form');
    document.querySelectorAll('.cancel-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = '/reservations/' + btn.dataset.cancelId + '/cancel';
            modal.removeAttribute('hidden');
        });
    });
    document.getElementById('confirm-no').addEventListener('click', () => modal.setAttribute('hidden', ''));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.setAttribute('hidden', ''); });
</script>
