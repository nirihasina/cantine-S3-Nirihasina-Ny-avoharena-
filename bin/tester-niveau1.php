<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;


$port = 8099;
$base = "http://127.0.0.1:$port";

// Lance un serveur PHP temporaire sur le dossier public/.
$serveur = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$port", '-t', __DIR__ . '/../public'],
    [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
    $tubes
);
register_shutdown_function(static function () use ($serveur): void {
    proc_terminate($serveur);
});

// Attend que le serveur réponde (2 secondes au plus).
$pret = false;
for ($i = 0; $i < 20 && !$pret; $i++) {
    $socket = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.2);
    if ($socket) {
        fclose($socket);
        $pret = true;
    } else {
        usleep(100000);
    }
}
if (!$pret) {
    fwrite(STDERR, "Le serveur de test n'a pas démarré sur le port $port.\n");
    exit(2);
}

$compter = static fn (): int => (int) Database::connexion()->query('SELECT COUNT(*) FROM reservations')->fetchColumn();

$cas = require __DIR__ . '/../tests/cas-niveau1.php';
$echecs = 0;

foreach ($cas as [$numero, $client, $menu, $couverts, $debut, $fin, $attendu]) {
    Database::creer();                       // base propre pour chaque cas
    $avant = $compter();

    $contexte = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query([
            'client' => $client, 'menu' => $menu, 'couverts' => $couverts,
            'date_debut' => $debut, 'date_fin' => $fin, 'date_jour' => '2026-03-02',
        ]),
        'ignore_errors' => true,
    ]]);
    $page = (string) file_get_contents("$base/reserver", false, $contexte);
    $apres = $compter();

    $type = null;
    $message = '(aucun message trouvé)';
    if (preg_match('#<div class="message (succes|erreur)">(.*?)</div>#s', $page, $m)) {
        $type = $m[1];
        $message = html_entity_decode(trim($m[2]), ENT_QUOTES, 'UTF-8');
    }

    if ($attendu === 'OK') {
        $ok = $type === 'succes' && $apres === $avant + 1;      // accepté et bien enregistré
    } else {
        $ok = $type === 'erreur' && str_starts_with($message, $attendu . ' :') && $apres === $avant;  // refus, rien enregistré
    }

    printf("%s  %-18s attendu %-3s %s\n", $ok ? 'OK   ' : 'ECHEC', $numero, $attendu, $ok ? '' : '→ ' . $message);
    $echecs += $ok ? 0 : 1;
}

Database::creer();                           // on laisse une base propre à la fin
echo "\n" . (count($cas) - $echecs) . '/' . count($cas) . " cas réussis\n";
exit($echecs === 0 ? 0 : 1);