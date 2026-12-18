<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

/**
 * T3 : règles R3 (délai de préparation) et R4 (disponibilité de la cuisine).
 * La date du jour vient toujours du formulaire : aucune lecture de l'horloge.
 */
final class Disponibilite
{
    public const DELAI_MIN = 2;            // jours entre la date du jour et le premier jour
    public const COUVERTS_PAR_JOUR = 120;  // capacité de la cuisine

    /**
     * Contrôle R3 puis R4. Renvoie null si tout est correct, sinon le message de refus.
     * À appeler seulement quand R1 et R2 sont passées (dates et couverts déjà valides).
     */
    public static function verifier(PDO $pdo, string $dateJour, string $debut, string $fin, int $couverts): ?string
    {
        if (!self::dateExiste($dateJour)) {
            return 'Date du jour invalide : utilisez le format AAAA-MM-JJ.';
        }

        return self::delai($dateJour, $debut)                    // R3
            ?? self::capacite($pdo, $debut, $fin, $couverts);    // R4
    }

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour. */
    public static function delai(string $dateJour, string $debut): ?string
    {
        if (self::ecart($dateJour, $debut) < self::DELAI_MIN) {
            return 'R3 : le premier jour doit tomber au moins ' . self::DELAI_MIN
                . ' jours après la date du jour (' . $dateJour . ').';
        }

        return null;
    }

    /**
     * Couverts déjà réservés un jour donné : somme des couverts des réservations
     * CONFIRMÉES dont la période contient ce jour. Les réservations annulées ne comptent pas.
     */
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $req = $pdo->prepare(
            'SELECT COALESCE(SUM(couverts), 0)
               FROM reservations
              WHERE statut = \'confirmee\'
                AND date_debut <= :jour
                AND date_fin >= :jour'
        );
        $req->execute([':jour' => $jour]);

        return (int) $req->fetchColumn();
    }

    /** R4 : pour chaque jour, déjà réservés + demandés <= 120. Un seul jour en dépassement refuse tout. */
    public static function capacite(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new DateTimeImmutable($debut);
        $dernier = new DateTimeImmutable($fin);

        while ($jour <= $dernier) {
            $date = $jour->format('Y-m-d');
            $deja = self::couvertsReserves($pdo, $date);

            if ($deja + $couverts > self::COUVERTS_PAR_JOUR) {
                return 'R4 : le ' . $date . ' il reste ' . max(0, self::COUVERTS_PAR_JOUR - $deja)
                    . ' couverts sur ' . self::COUVERTS_PAR_JOUR . ' (' . $deja . ' déjà réservés), '
                    . $couverts . ' demandés.';
            }

            $jour = $jour->modify('+1 day');
        }

        return null;
    }

    /** Nombre de jours de $de à $a (négatif si $a est avant $de). */
    private static function ecart(string $de, string $a): int
    {
        return (int) (new DateTimeImmutable($de))->diff(new DateTimeImmutable($a))->format('%r%a');
    }

    private static function dateExiste(string $texte): bool
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    }
}