<?php

/**
 * Formulaire salle (création / édition) — design « Campus Salles ».
 *
 * @var \App\Model\Salle|null $salle
 * @var string $action
 * @var array<string, list<string>> $erreurs
 * @var array<string, mixed> $anciennes
 */
$types = [
    'cours'        => 'Cours',
    'informatique' => 'Informatique',
    'laboratoire'  => 'Laboratoire',
    'amphitheatre' => 'Amphithéâtre',
    'reunion'      => 'Réunion',
];
$valeur = static function (string $cle, mixed $defaut = '') use ($salle, $anciennes): mixed {
    if (array_key_exists($cle, $anciennes)) {
        return $anciennes[$cle];
    }
    return $salle !== null ? ($salle->{$cle} ?? $defaut) : $defaut;
};
$erreur = static function (string $cle) use ($erreurs): string {
    return $erreurs[$cle][0] ?? '';
};
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">
    <div class="max-w-2xl w-full mx-auto flex flex-col gap-6">
        <div>
            <a href="/salles" class="inline-flex items-center gap-1.5 font-label text-label-sm text-primary hover:text-primary-dark mb-2">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Retour aux salles</span>
            </a>
            <h1 class="font-headline text-headline-lg text-on-surface"><?= $salle === null ? 'Ajouter une salle' : 'Modifier la salle' ?></h1>
        </div>

        <?php if ($erreurs !== []) : ?>
            <div role="alert" class="flex items-start gap-3 p-4 rounded bg-danger-container border border-danger text-on-danger-container">
                <span class="material-symbols-outlined shrink-0 mt-0.5" aria-hidden="true">error</span>
                <div>
                    <h2 class="font-title text-title-md">Veuillez corriger les champs ci-dessous.</h2>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= st_e($action) ?>" novalidate class="bg-surface border border-outline rounded p-6 sm:p-8 shadow-sm flex flex-col gap-6">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Nom de la salle *</span>
                <input name="nom" type="text" value="<?= st_e($valeur('nom')) ?>" minlength="2" maxlength="100" aria-invalid="<?= $erreur('nom') !== '' ? 'true' : 'false' ?>" class="w-full rounded border <?= $erreur('nom') !== '' ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline-strong focus:border-primary focus:ring-primary/20' ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:ring-2 focus:outline-none">
                <?php if ($erreur('nom') !== '') : ?>
                    <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('nom')) ?></span>
                <?php else : ?>
                    <span class="font-body text-body-sm text-on-surface-muted">Entre 2 et 100 caractères.</span>
                <?php endif; ?>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Bâtiment *</span>
                <input name="batiment" type="text" value="<?= st_e($valeur('batiment')) ?>" minlength="2" maxlength="100" aria-invalid="<?= $erreur('batiment') !== '' ? 'true' : 'false' ?>" class="w-full rounded border <?= $erreur('batiment') !== '' ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline-strong focus:border-primary focus:ring-primary/20' ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:ring-2 focus:outline-none">
                <?php if ($erreur('batiment') !== '') : ?>
                    <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('batiment')) ?></span>
                <?php else : ?>
                    <span class="font-body text-body-sm text-on-surface-muted">Entre 2 et 100 caractères (ex. Bâtiment Sciences).</span>
                <?php endif; ?>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Capacité (places) *</span>
                    <input name="capacite" type="number" value="<?= st_e($valeur('capacite')) ?>" min="1" max="1000" aria-invalid="<?= $erreur('capacite') !== '' ? 'true' : 'false' ?>" class="w-full rounded border <?= $erreur('capacite') !== '' ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline-strong focus:border-primary focus:ring-primary/20' ?> bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:ring-2 focus:outline-none">
                    <?php if ($erreur('capacite') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('capacite')) ?></span>
                    <?php else : ?>
                        <span class="font-body text-body-sm text-on-surface-muted">Entier compris entre 1 et 1000.</span>
                    <?php endif; ?>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Type de salle *</span>
                    <select name="type" class="w-full rounded border border-outline-strong bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        <?php foreach ($types as $cle => $libelle) : ?>
                            <option value="<?= st_e($cle) ?>"<?= (string) $valeur('type', 'cours') === $cle ? ' selected' : '' ?>><?= st_e($libelle) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($erreur('type') !== '') : ?>
                        <span role="alert" class="font-body text-body-sm text-danger"><?= st_e($erreur('type')) ?></span>
                    <?php endif; ?>
                </label>
            </div>

            <label class="flex items-start gap-3 p-4 rounded bg-surface-subtle border border-outline cursor-pointer">
                <input name="active" type="checkbox" value="1"<?= $valeur('active', true) ? ' checked' : '' ?> class="mt-0.5 rounded border-outline-strong text-primary focus:ring-primary">
                <span class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Salle active (réservable)</span>
                    <span class="font-body text-body-sm text-on-surface-muted">Décochez cette case pour rendre la salle temporairement indisponible à la réservation.</span>
                </span>
            </label>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-outline">
                <a href="/salles" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-surface text-on-surface border border-outline font-label text-label-lg shadow-sm hover:bg-surface-subtle transition-colors duration-state-change">Annuler</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg shadow-sm hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change">💾 Enregistrer</button>
            </div>
        </form>
    </div>
</main>
