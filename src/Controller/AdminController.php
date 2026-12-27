<?php

declare(strict_types=1);

namespace App\Controller;


final class AdminController
{
    public function index(): string
    {
        // Vérification simple du rôle admin
        if (!($_SESSION['user_role'] ?? null) === 'admin') {
            http_response_code(403);
            return (new \App\View\View(dirname(__DIR__, 2) . '/templates'))->rendu('error/404.php', ['titre' => 'Accès interdit'], null);
        }

        return (new \App\View\View(dirname(__DIR__, 2) . '/templates'))->rendu('admin/index.php', [
            'titre' => 'Tableau de bord administrateur',
        ]);
    }
}
