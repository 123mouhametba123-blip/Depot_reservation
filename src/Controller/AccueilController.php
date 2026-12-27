<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\View\View;


final class AccueilController
{
    public function __construct(
        private readonly SalleRepositoryInterface $salles,
        private readonly ReservationRepositoryInterface $reservations,
        private readonly View $vue,
    ) {
    }

    public function index(): string
    {
        $toutesSalles = $this->salles->lister();
        $reservations = $this->reservations->lister();
        $capaciteTotale = array_sum(array_map(static fn ($salle): int => (int) $salle->capacite, $toutesSalles));
        $nbSallesActives = count(array_filter($toutesSalles, static fn ($salle): bool => (bool) $salle->active));

        return $this->vue->rendu('accueil.php', [
            'titre'           => 'Bienvenue',
            'nbSalles'        => count($toutesSalles),
            'nbReservations'  => count($reservations),
            'nbSallesActives' => $nbSallesActives,
            'capaciteTotale'  => $capaciteTotale,
            'prochaines'      => array_slice($reservations, 0, 3),
        ]);
    }
}