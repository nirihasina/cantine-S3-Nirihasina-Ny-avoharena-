# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |RAZAFIMAMPIANDRA Nirihasina Erico| ETU004829 | Nirihasina |
| Étudiant B |RASOLONJATOVO Ny avoharena Tiantsoa| ETU004873 | suns-007 |

Adresse du dépôt public : https://github.com/nirihasina/cantine-S3-Nirihasina-Ny-avoharena-.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

Les règles sont contrôlées dans la route POST /reserver de public/index.php, dans l'ordre R1, R2, R3, R4. Le premier refus affiche son message seul et rien n'est enregistré.
R1 (nom, couverts, menu) : le nom est compté avec preg_match_all('/./us') pour bien compter les lettres accentuées. Les couverts sont vérifiés avec ctype_digit : « abc » et « 12,5 » sont refusés. Le menu est cherché dans la table menus.
La date du jour vient du champ date_jour du formulaire, jamais de l'horloge du serveur.
Toutes les requêtes SQL sont préparées (prepare et execute).
Pour l'instant, la réservation est enregistrée avec montant = 0 et statut = 'confirmee' (le prix arrive au niveau 2).
Difficulté : le git push a d'abord échoué avec l'erreur gnutls_handshake() failed. Cause probable : un proxy ou le réseau. Solution : vérifier la configuration proxy de Git et la connexion (à compléter avec ce qui a marché).


---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») se contournent facilement : on peut modifier la page avec les outils du navigateur, désactiver JavaScript ou envoyer la requête avec `curl` sans passer par la page. Ils ne sont qu'une aide pour l'utilisateur. Seul le code PHP, côté serveur, est fiable. Ici les champs sont aussi volontairement en texte libre, pour pouvoir essayer « abc » ou « 10/04/2026 ».
2. La règle est appliquée dans `Disponibilite::couvertsReserves()` (fichier `src/Disponibilite.php`), dans la requête SQL : `WHERE statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des refus « R4 » pour des jours qui ont en réalité de la place : le 2026-03-10, la réservation annulée de 50 couverts serait comptée (80 + 50 + 40 = 170) et le cas N1-22 serait refusé à tort.
3. Un ordre fixe rend le résultat prévisible (même saisie, même message) et il est nécessaire : R3 et R4 calculent avec des dates et un nombre de couverts qui doivent d'abord avoir été validés par R1 et R2. Exemple : couverts « abc » et date de fin avant la date de début violent R1 et R2 en même temps ; c'est **R1** qui s'affiche (cas `extra-deux-erreurs` du script de test).

### Niveau 2

1. 
2. 
3. 
