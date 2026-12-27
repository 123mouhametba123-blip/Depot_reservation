<?php

/**
 * Formulaire de réservation — design « Campus Salles — Émeraude & Encre ».
 *
 * @var null $reservation
 * @var string $action
 * @var list<\App\Model\Salle> $salles
 * @var array<string, list<string>> $erreurs
 * @var array<string, mixed> $anciennes
 */
$sallePreselectionnee = $_GET['salle'] ?? ($anciennes['salle_id'] ?? '');
$anciennes += ['responsable' => '', 'email' => '', 'motif' => '', 'date_debut' => '', 'date_fin' => ''];
$erreur = static function (string $cle) use ($erreurs): string {
    return $erreurs[$cle][0] ?? '';
};
$general = $erreurs['general'][0] ?? ($erreurs !== [] ? 'Veuillez corriger les informations saisies.' : '');
$classeChamp = static function (string $cle) use ($erreurs): string {
    return ($erreurs[$cle] ?? []) !== []
        ? 'border-danger focus:border-danger focus:ring-danger/20'
        : 'border-outline-strong focus:border-primary focus:ring-primary/20';
};
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">
    <div class="max-w-2xl w-full mx-auto flex flex-col gap-6">
        <div>
            <a href="/reservations" class="inline-flex items-center gap-1.5 font-label text-label-sm text-primary hover:text-primary-dark mb-2">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Retour aux réservations</span>
            </a>
            <h1 class="font-headline text-headline-lg text-on-surface">Nouvelle réservation</h1>
            <p class="font-body text-body-md text-on-background mt-1">Planifiez un créneau sur une salle active (durée maximale : 4 heures).</p>
        </div>

        <div class="bg-surface border border-outline rounded p-4 flex flex-col gap-2">
            <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider">Règles de réservation</span>
            <p class="font-body text-body-sm text-on-surface-muted">Salle active · créneau futur · durée ≤ 4 h · aucun chevauchement avec une réservation confirmée · annulation possible à tout moment.</p>
        </div>

        <?php if ($general !== '') : ?>
            <div id="banner-error" role="alert" aria-label="Erreur de réservation" class="flex items-start gap-3 p-4 rounded bg-danger-container border border-danger text-on-danger-container">
                <span class="material-symbols-outlined shrink-0 mt-0.5" aria-hidden="true">error</span>
                <div>
                    <h2 class="font-title text-title-md">Impossible d'enregistrer la réservation</h2>
                    <p class="font-body text-body-md"><?= st_e($general) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= st_e($action) ?>" class="bg-surface border border-outline rounded p-6 sm:p-8 shadow-sm flex flex-col gap-5">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Salle *</span>
                <select name="salle_id" class="w-full rounded border <?= $classeChamp('salle_id') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:ring-2 focus:outline-none">
                    <?php foreach ($salles as $salle) : ?>
                        <?php if (!$salle->active && (string) $sallePreselectionnee !== (string) $salle->id) { continue; } ?>
                        <option value="<?= st_e($salle->id) ?>"<?= (string) $sallePreselectionnee === (string) $salle->id ? ' selected' : '' ?>><?= st_e($salle->nom) ?> · <?= st_e($salle->batiment) ?> (<?= st_e($salle->capacite) ?> places)<?= $salle->active ? '' : ' — inactive' ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($erreur('salle_id') !== '') : ?>
                    <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('salle_id')) ?></span>
                <?php endif; ?>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Responsable *</span>
                    <input name="responsable" type="text" value="<?= st_e($anciennes['responsable']) ?>" minlength="2" maxlength="120" class="w-full rounded border <?= $classeChamp('responsable') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:ring-2 focus:outline-none">
                    <?php if ($erreur('responsable') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('responsable')) ?></span>
                    <?php else : ?>
                        <span class="font-body text-body-sm text-on-surface-muted">2 à 120 caractères.</span>
                    <?php endif; ?>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Email *</span>
                    <input name="email" type="email" value="<?= st_e($anciennes['email']) ?>" class="w-full rounded border <?= $classeChamp('email') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:ring-2 focus:outline-none">
                    <?php if ($erreur('email') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('email')) ?></span>
                    <?php endif; ?>
                </label>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Motif *</span>
                <input name="motif" type="text" value="<?= st_e($anciennes['motif']) ?>" minlength="5" maxlength="255" class="w-full rounded border <?= $classeChamp('motif') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:ring-2 focus:outline-none">
                <?php if ($erreur('motif') !== '') : ?>
                    <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('motif')) ?></span>
                <?php else : ?>
                    <span class="font-body text-body-sm text-on-surface-muted">Entre 5 et 255 caractères.</span>
                <?php endif; ?>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Début *</span>
                    <input name="date_debut" type="datetime-local" value="<?= st_e($anciennes['date_debut']) ?>" class="w-full rounded border <?= $classeChamp('date_debut') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:ring-2 focus:outline-none">
                    <?php if ($erreur('date_debut') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('date_debut')) ?></span>
                    <?php endif; ?>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Fin *</span>
                    <input name="date_fin" type="datetime-local" value="<?= st_e($anciennes['date_fin']) ?>" class="w-full rounded border <?= $classeChamp('date_fin') ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:ring-2 focus:outline-none">
                    <?php if ($erreur('date_fin') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('date_fin')) ?></span>
                    <?php endif; ?>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline">
                <a href="/reservations" class="px-5 py-2.5 rounded bg-surface text-on-surface border border-outline font-label text-label-lg shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">Annuler</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg shadow-sm hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change">🗓️ Enregistrer</button>
            </div>
        </form>
    </div>
</main>
