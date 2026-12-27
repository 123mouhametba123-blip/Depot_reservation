<?php

/**
 * Page d'inscription — design « Campus Salles — Émeraude & Encre ».
 *
 * Style architectural moderne, sobre et chaleureux, inspirée des portails académiques modernes.
 * Hiérarchie : Cartes blanches nettes sur fond albâtre (#F6F7F5), barre de navigation
 * supérieure sombre dégradée obsidienne-émeraude (#111A17 → #0F5243).
 *
 * @var list<string> $erreurs
 * @var array<string, mixed> $anciennes
 */
$erreur = $erreurs ?? [];
$anciennes = $anciennes ?? ['name' => '', 'email' => '', 'password' => ''];
$isAuthenticated = $_SESSION['authenticated'] ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Réservation de salles</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/stitch.css">
    <style>
        :root {
            --primary: #0F5243;
            --primary-dark: #00382C;
            --primary-container: #DBE5DF;
            --on-primary-container: #00382C;
            --accent: #D97707;
            --on-accent: #2F1500;
            --accent-container: #FFEDE3;
            --on-accent-container: #6E3900;
            --background: #F6F7F5;
            --on-background: #151D1A;
            --surface: #FFFFFF;
            --on-surface: #151D1A;
            --surface-subtle: #EEF1F0;
            --on-surface-muted: #404945;
            --outline: #DBE5DF;
            --outline-strong: #BFC9C4;
            --success: #15803D;
            --on-success: #FFFFFF;
            --success-container: #DCFCE7;
            --on-success-container: #14532D;
            --danger: #BA1A1A;
            --on-danger: #FFFFFF;
            --danger-container: #FFDAD6;
            --on-danger-container: #93000A;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--background);
            color: var(--on-background);
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .conteneur { max-width: 920px; width: 100%; padding: 0 1.25rem; }

        /* Formulaire d'inscription */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--outline);
            border-radius: var(--radius-card, 12px);
            padding: 2.5rem 2rem 2rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08), 0 4px 16px rgba(15, 23, 42, 0.06);
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }

        .form-card h2 {
            font-family: "Alata", sans-serif;
            font-size: 24px;
            font-weight: 400;
            line-height: 32px;
            letter-spacing: -0.2px;
            color: var(--on-background);
            text-align: center;
            margin: 0 0 2rem 0;
        }

        .form-card p {
            font-family: "Instrument Sans", sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 0px;
            color: var(--on-surface-muted);
            text-align: center;
            margin: 0 0 1.5rem 0;
        }

        .form-card form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-label {
            display: block;
            font-family: "Instrument Sans", sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 20px;
            letter-spacing: 0px;
            color: var(--on-surface-muted);
            margin-bottom: 0.35rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--outline);
            border-radius: 8px;
            font: inherit;
            background: #fff;
            color: var(--on-surface);
            font-family: inherit;
            font-size: 14px;
            transition: border-color 120ms ease-out, box-shadow 120ms ease-out;
        }

        .form-input:hover {
            border-color: #a0aec0;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-container);
        }

        .form-input::placeholder {
            color: var(--on-surface-muted);
        }

        .form-input-danger {
            border-color: var(--danger) !important;
        }

        .form-input-danger:focus {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px var(--danger-container) !important;
        }

        .form-error-msg {
            font-family: "Instrument Sans", sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 0.25px;
            color: var(--danger);
            margin-top: 0.25rem;
            text-align: left;
        }

        .form-submit-btn {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 0;
            border-radius: 8px;
            background: var(--primary);
            color: var(--on-primary);
            font-family: "Instrument Sans", sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 20px;
            letter-spacing: 0px;
            text-align: center;
            cursor: pointer;
            transition: background 120ms ease-out, transform 80ms ease-out;
        }

        .form-submit-btn:hover {
            background: var(--primary-dark);
        }

        .form-submit-btn:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .form-submit-btn:active {
            transform: scale(0.98);
        }

        /* Liens */
        .link-accent {
            color: var(--primary);
            text-decoration: none;
            font-family: "Instrument Sans", sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 20px;
            letter-spacing: 0px;
            transition: color 120ms ease-out;
        }

        .link-accent:hover {
            color: var(--primary-dark);
        }

        .link-divider {
            overflow: hidden;
            padding: 0.5rem 0;
            text-align: center;
        }

        .line-through {
            height: 1px;
            margin: 0.5rem 0;
            background: var(--on-surface-muted);
        }

        /* Texte secondaire */
        .text-muted {
            font-family: "Instrument Sans", sans-serif;
            font-size: 12px;
            font-weight: 600;
            line-height: 16px;
            letter-spacing: 0.25px;
            color: var(--on-surface-muted);
        }

        .text-center { text-align: center; }

        /* Illustration / branding subtil */
        .brand-symbol {
            width: 40px;
            height: 40px;
            margin: 0 auto 1.5rem;
            background: var(--primary-container);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="conteneur">
        <!-- Symbole/icône -->
        <div class="brand-symbol" aria-hidden="true">🏫</div>

        <form class="form-card" method="post">
            <h2>Inscription</h2>

            <?php if ($erreur !== []): ?>
                <p class="form-error-msg">Veuillez corriger les champs ci-dessous.</p>
            <?php endif; ?>

            <form>
                <label class="form-label" for="name">Nom *</label>
                <input
                    class="form-input"
                    id="name"
                    name="name"
                    type="text"
                    value="<?= st_e($anciennes['name']) ?>"
                    required
                    autocomplete="name"
                >

                <label class="form-label" for="email">Email *</label>
                <input
                    class="form-input"
                    id="email"
                    name="email"
                    type="email"
                    value="<?= st_e($anciennes['email']) ?>"
                    required
                    autocomplete="email"
                >

                <label class="form-label" for="password">Mot de passe *</label>
                <input
                    class="form-input"
                    id="password"
                    name="password"
                    type="password"
                    minlength="6"
                    required
                    autocomplete="new-password"
                >
                <span class="text-muted">Minimum 6 caractères.</span>

                <button class="form-submit-btn" type="submit">S'inscrire</button>

                <div class="link-divider">
                    <span class="link-accent">Déjà inscrit ? </span><a class="link-accent" href="/connexion">Connectez-vous</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
