<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\View;
use Respect\Validation\Validator as v;


final class AuthController
{
    public function showLoginForm(): string
    {
        return (new View(dirname(__DIR__, 2) . '/templates'))->rendu('auth/login.php', [
            'titre' => 'Connexion',
        ]);
    }

    public function login(): string
    {
        $data = [
            'email'    => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
        ];

        // Validation simple
        $erreurs = [];

        if (empty($data['email'])) {
            $erreurs[] = 'Email requis.';
        } elseif (!v::email()->validate($data['email'])) {
            $erreurs[] = 'Email invalide.';
        }

        if (empty($data['password'])) {
            $erreurs[] = 'Mot de passe requis.';
        }

        if ($erreurs) {
            return (new View(dirname(__DIR__, 2) . '/templates'))->rendu('auth/login.php', [
                'titre' => 'Connexion',
                'erreurs' => $erreurs,
                'anciennes' => $data,
            ]);
        }

        // Vérification simplifiée (en production, vérifier en BDD)
        // Pour l'instant, on admet : admin@test.com / password
        if ($data['email'] === 'admin@test.com' && $data['password'] === 'password') {
            session_start();
            $_SESSION['authenticated'] = true;
            $_SESSION['user_role'] = 'admin';
            $_SESSION['user_name'] = 'Administrateur';

            // Redirection selon le rôle
            if ($_SESSION['user_role'] === 'admin') {
                header('Location: /admin');
            } else {
                header('Location: /');
            }
            exit;
        }

        $erreurs[] = 'Identifiants incorrects.';

        return (new View(dirname(__DIR__, 2) . '/templates'))->rendu('auth/login.php', [
            'titre' => 'Connexion',
            'erreurs' => $erreurs,
            'anciennes' => $data,
        ]);
    }

    public function showRegisterForm(): string
    {
        return (new View(dirname(__DIR__, 2) . '/templates'))->rendu('auth/register.php', [
            'titre' => 'Inscription',
        ]);
    }

    public function register(): string
    {
        $data = [
            'name'     => $_POST['name'] ?? '',
            'email'    => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'role'     => 'user',
        ];

        $erreurs = [];

        if (empty($data['name'])) {
            $erreurs[] = 'Nom requis.';
        }
        if (empty($data['email'])) {
            $erreurs[] = 'Email requis.';
        } elseif (!v::email()->validate($data['email'])) {
            $erreurs[] = 'Email invalide.';
        }
        if (empty($data['password']) || mb_strlen($data['password']) < 6) {
            $erreurs[] = 'Mot de passe requis (min 6 caractères).';
        }

        if ($erreurs) {
            return (new View(dirname(__DIR__, 2) . '/templates'))->rendu('auth/register.php', [
                'titre' => 'Inscription',
                'erreurs' => $erreurs,
                'anciennes' => $data,
            ]);
        }

        // Enregistrement "simulé" - en production, inserer en BDD
        session_start();
        $_SESSION['authenticated'] = true;
        $_SESSION['user_role'] = $data['role'];
        $_SESSION['user_name'] = $data['name'];

        // Redirection selon le rôle
        if ($_SESSION['user_role'] === 'admin') {
            header('Location: /admin');
        } else {
            header('Location: /');
        }
        exit;
    }

    public function logout(): string
    {
        session_start();
        session_destroy();

        header('Location: /connexion');
        exit;
    }
}
