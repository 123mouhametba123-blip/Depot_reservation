<?php

declare(strict_types=1);

/** Fonctions d'aide partagées par les gabarits (design « Campus Salles »). */

if (!function_exists('st_e')) {
    function st_e(mixed $valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('st_date')) {
    function st_date(mixed $valeur, string $format = 'd/m/Y H:i'): string
    {
        if ($valeur instanceof DateTimeInterface) {
            return $valeur->format($format);
        }
        if (is_string($valeur) && $valeur !== '') {
            try {
                return (new DateTimeImmutable($valeur))->format($format);
            } catch (Throwable) {
                return $valeur;
            }
        }
        return '—';
    }
}

if (!function_exists('st_duree')) {
    function st_duree(mixed $debut, mixed $fin): string
    {
        try {
            $d = $debut instanceof DateTimeInterface ? DateTimeImmutable::createFromInterface($debut) : new DateTimeImmutable((string) $debut);
            $f = $fin instanceof DateTimeInterface ? DateTimeImmutable::createFromInterface($fin) : new DateTimeImmutable((string) $fin);
        } catch (Throwable) {
            return '';
        }
        $minutes = (int) round(($f->getTimestamp() - $d->getTimestamp()) / 60);
        if ($minutes <= 0) {
            return '';
        }
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        return $h > 0 ? " ({$h} h" . ($m > 0 ? sprintf(' %02d', $m) : '') . ')' : " ({$m} min)";
    }
}

if (!function_exists('st_type_salle')) {
    /** @return array{icone: string, libelle: string, image: string} */
    function st_type_salle(string $type): array
    {
        return match ($type) {
            'amphitheatre' => ['icone' => 'podium', 'libelle' => 'Amphithéâtre', 'image' => 'image_1.webp'],
            'informatique' => ['icone' => 'computer', 'libelle' => 'Informatique', 'image' => 'image_2.webp'],
            'laboratoire'  => ['icone' => 'science', 'libelle' => 'Laboratoire', 'image' => 'image_3.webp'],
            'cours'        => ['icone' => 'school', 'libelle' => 'Cours', 'image' => 'image_4.webp'],
            'reunion'      => ['icone' => 'groups', 'libelle' => 'Réunion', 'image' => 'image_5.webp'],
            default        => ['icone' => 'meeting_room', 'libelle' => ucfirst($type), 'image' => 'image_6.webp'],
        };
    }
}

if (!function_exists('st_pastille_statut')) {
    function st_pastille_statut(bool $annulee): string
    {
        return $annulee
            ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">✖ annulée</span>'
            : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">✔ confirmée</span>';
    }
}
