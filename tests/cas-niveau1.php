<?php

// Jeux d'essai du niveau 1 (ENONCE.md, section 4) : N1-01 à N1-24, plus quelques cas de limites.
// Date du jour : 2026-03-02 pour tous les cas.
// [numéro, client, menu, couverts, début, fin, attendu]   attendu : 'OK' ou 'R1', 'R2', 'R3', 'R4'
return [
    ['N1-01', '', 'classique', '20', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-02', '   ', 'classique', '20', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-03', str_repeat('a', 41), 'classique', '20', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-04', 'Rakoto', 'classique', '0', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-05', 'Rakoto', 'classique', '51', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-06', 'Rakoto', 'classique', 'abc', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-07', 'Rakoto', 'classique', '12,5', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-08', 'Rakoto', 'poulet', '20', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-09', 'Rakoto', 'classique', '50', '2026-04-20', '2026-04-20', 'OK'],
    ['N1-10', 'Rakoto', 'classique', '20', '2026-04-12', '2026-04-11', 'R2'],
    ['N1-11', 'Rakoto', 'classique', '20', '2026-02-30', '2026-02-30', 'R2'],
    ['N1-12', 'Rakoto', 'classique', '20', '10/04/2026', '10/04/2026', 'R2'],
    ['N1-13', 'Rakoto', 'classique', '20', '2026-04-10', '2026-04-15', 'R2'],
    ['N1-14', 'Rakoto', 'classique', '20', '2026-04-27', '2026-05-01', 'OK'],
    ['N1-15', 'Rakoto', 'classique', '20', '2026-03-02', '2026-03-02', 'R3'],
    ['N1-16', 'Rakoto', 'classique', '20', '2026-03-03', '2026-03-03', 'R3'],
    ['N1-17', 'Rakoto', 'classique', '20', '2026-03-04', '2026-03-04', 'OK'],
    ['N1-18', 'Rakoto', 'classique', '10', '2026-03-11', '2026-03-11', 'OK'],
    ['N1-19', 'Rakoto', 'classique', '11', '2026-03-11', '2026-03-11', 'R4'],
    ['N1-20', 'Rakoto', 'classique', '10', '2026-03-12', '2026-03-14', 'OK'],
    ['N1-21', 'Rakoto', 'classique', '11', '2026-03-12', '2026-03-14', 'R4'],
    ['N1-22', 'Rakoto', 'classique', '40', '2026-03-10', '2026-03-10', 'OK'],
    ['N1-23', 'Rakoto', 'classique', '11', '2026-03-08', '2026-03-12', 'R4'],
    ['N1-24', 'Rakoto', 'classique', '50', '2026-03-20', '2026-03-22', 'OK'],

    ['extra-nom-40', str_repeat('a', 40), 'classique', '20', '2026-04-10', '2026-04-10', 'OK'],
    ['extra-couverts-neg', 'Rakoto', 'classique', '-5', '2026-04-10', '2026-04-10', 'R1'],
    ['extra-deux-erreurs', 'Rakoto', 'classique', 'abc', '2026-04-12', '2026-04-11', 'R1'],
];
