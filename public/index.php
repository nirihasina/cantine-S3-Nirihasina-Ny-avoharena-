<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});


// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).



// T1 : route pour effectuer une réservation
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    // Lecture du formulaire
    $client     = trim($_POST['client'] ?? '');
    $menu       = trim($_POST['menu'] ?? '');
    $couverts   = trim($_POST['couverts'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin   = trim($_POST['date_fin'] ?? '');
    $date_jour  = trim($_POST['date_jour'] ?? '2026-03-02');

    $message = null;
    $type = 'erreur';

    // R1 : saisies correctes
    preg_match_all('/./us', $client, $caracteres);

    if (count($caracteres[0]) < 1 || count($caracteres[0]) > 40) {
        $message = "R1 : Le nom doit contenir entre 1 et 40 caractères.";
    } elseif (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        $message = "R1 : Le nombre de couverts doit être entre 1 et 50.";
    } else {
        $req = $pdo->prepare('SELECT code FROM menus WHERE code = ?');
        $req->execute([$menu]);
        if (!$req->fetch()) {
            $message = "R1 : Le menu sélectionné n'existe pas.";
        }
    }

       // R2 : dates correctes (seulement si R1 est passée)
    if ($message === null) {
        $debut = DateTime::createFromFormat('!Y-m-d', $date_debut);
        $fin   = DateTime::createFromFormat('!Y-m-d', $date_fin);

        if ($debut === false || $debut->format('Y-m-d') !== $date_debut
            || $fin === false || $fin->format('Y-m-d') !== $date_fin) {
            $message = "R2 : Les dates doivent être au format AAAA-MM-JJ et exister.";
        } elseif ($fin < $debut) {
            $message = "R2 : La date de fin ne peut pas être avant la date de début.";
        } elseif ((int) $debut->diff($fin)->days + 1 > 5) {
            $message = "R2 : La réservation dure au plus 5 jours.";
        }
    }

    // R3, R4 : à ajouter ici, avant l'enregistrement
    if ($message === null) {
    $message = Disponibilite::verifier($pdo, $date_jour, $date_debut, $date_fin, (int) $couverts);
    }
    // Enregistrement (montant = 0 pour l'instant) si aucun refus
    if ($message === null) {
        $req = $pdo->prepare(
            'INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, 0, \'confirmee\', ?)'
        );
        $req->execute([$client, $menu, (int) $couverts, $date_debut, $date_fin, $date_jour]);

        $message = "Réservation enregistrée (n° " . $pdo->lastInsertId() . ").";
        $type = 'succes';
    }

    // Réafficher la page
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $type === 'succes' ? [] : $_POST,
        'dateJour' => $date_jour,
    ]);
});

Flight::start();