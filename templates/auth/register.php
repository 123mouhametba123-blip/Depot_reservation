<?php

/**
 * Page d'inscription — design « Campus Salles ».
 *
 * @var list<string> $erreurs
 * @var array<string, mixed> $anciennes
 */
$erreur = $erreurs ?? [];
$anciennes = $anciennes ?? ['name' => '', 'email' => '', 'password' => ''];
?>
<main class="flex-1 max-w-[420px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">
    <div class="bg-surface border border-outline rounded p-6 sm:p-8 shadow-sm flex flex-col gap-6">
        <h1 class="font-headline text-headline-lg text-on-surface text-center">Inscription</h1>

        <?php if ($erreur !== []) : ?>
            <div role="alert" class="flex items-start gap-3 p-4 rounded bg-danger-container border border-danger text-on-danger-container">
                <span class="material-symbols-outlined shrink-0 mt-0.5" aria-hidden="true">error</span>
                <div>
                    <h2 class="font-title text-title-md">Erreur d'inscription</h2>
                    <p class="font-body text-body-md">Veuillez corriger les champs ci-dessous.</p>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="font-label text-label-lg text-on-surface">Nom *</label>
                <input name="name" type="text" value="<?= st_e($anciennes['name']) ?>" required
                    class="w-full rounded border border-outline-strong bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label text-label-lg text-on-surface">Email *</label>
                <input name="email" type="email" value="<?= st_e($anciennes['email']) ?>" required
                    class="w-full rounded border border-outline-strong bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label text-label-lg text-on-surface">Mot de passe *</label>
                <input name="password" type="password" minlength="6" required
                    class="w-full rounded border border-outline-strong bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                <span class="font-body text-body-sm text-on-surface-muted">Minimum 6 caractères.</span>
            </div>

            <button type="submit"
                class="w-full rounded bg-primary text-on-primary font-label text-label-lg py-3 shadow-sm hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
                S'inscrire
            </button>
        </form>

        <p class="font-body text-body-sm text-on-surface-center mt-4 text-on-surface-muted">Déjà inscrit ? <a href="/connexion" class="text-primary hover:text-primary-dark transition-colors duration-state-change">Connectez-vous</a></p>
    </div>
</main>
