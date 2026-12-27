<?php

/**
 * Tableau de bord administrateur — design « Campus Salles ».
 *
 * Affichage simplifié : statistiques, gestion des utilisateurs, etc.
 */
?>
<main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 flex flex-col gap-6">

    <section aria-label="Statistiques admin" class="bg-surface border border-outline rounded p-6 sm:p-10 shadow-sm">
        <div class="max-w-[1200px] mx-auto flex flex-col sm:grid sm:grid-cols-3 gap-6 items-center">
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined" aria-hidden="true">admin_panel_settings</span>
                </div>
                <h2 class="font-headline text-headline-sm text-on-surface">Salles gérées</h2>
                <p class="font-display text-display-sm-mobile sm:text-display text-on-surface tabular-nums">5 salles</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded bg-success-container text-on-success-container flex items-center justify-center">
                    <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
                </div>
                <p class="font-headline text-headline-sm text-on-surface">Réservations actives</p>
                <p class="font-display text-display-sm-mobile sm:text-display text-on-surface tabular-nums">12 réservations</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded bg-accent-container text-on-accent-container flex items-center justify-center">
                    <span class="material-symbols-outlined" aria-hidden="true">groups</span>
                </div>
                <p class="font-headline text-headline-sm text-on-surface">Utilisateurs</p>
                <p class="font-display text-display-sm-mobile sm:text-display text-on-surface tabular-nums">3 utilisateurs</p>
            </div>
        </div>
    </section>

    <section aria-label="Actions admin" class="mt-6">
        <h2 class="font-headline text-headline-md text-on-surface mb-4">Actions rapides</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="/salles/create" class="group bg-surface border border-outline rounded p-4 hover:bg-primary/5 transition-colors duration-state-change">
                <span class="material-symbols-outlined group-hover:text-primary" aria-hidden="true">add</span>
                <div class="pt-2">
                    <p class="font-body text-body-sm text-on-surface-muted">Créer salle</p>
                    <p class="font-headline text-headline-xs text-primary font-semibold">+</p>
                </div>
            </a>
            <a href="/reservations" class="group bg-surface border border-outline rounded p-4 hover:bg-primary/5 transition-colors duration-state-change">
                <span class="material-symbols-outlined group-hover:text-primary" aria-hidden="true">calendar_month</span>
                <div class="pt-2">
                    <p class="font-body text-body-sm text-on-surface-muted">Voir réservations</p>
                    <p class="font-headline text-headline-xs text-primary font-semibold">→</p>
                </div>
            </a>
            <a href="/deconnexion" class="group bg-surface border border-outline rounded p-4 hover:bg-danger/5 transition-colors duration-state-change">
                <span class="material-symbols-outlined group-hover:text-danger" aria-hidden="true">logout</span>
                <div class="pt-2">
                    <p class="font-body text-body-sm text-on-surface-muted">Déconnexion</p>
                    <p class="font-headline text-headline-xs text-danger font-semibold">log out</p>
                </div>
            </a>
        </div>
    </section>

</main>
