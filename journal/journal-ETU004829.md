# Journal de travail : ETU004829
 
- **Nom et prénom** : Nirihasina
- **Numéro d'étudiant** : ETU004829
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/nirihasina/cantine-S3-Nirihasina-Ny-avoharena-.git
- **Binôme** : Ny avoharena (ETU004873)
 
## Journal des tâches
 
| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée  |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ », push | fa87057 | Page d'accueil affichée | |
| 2026-12-18 | T1 : route `POST /reserver`, lecture du formulaire, enregistrement avec montant 0, message de résultat | 261bf62| |  |
| | T2 : R1 et R2 | | | |
 
## Difficultés rencontrées
 
- **Push refusé.** `git push` a échoué avec « gnutls_handshake() failed: An unexpected TLS packet was received ». Cause : (à compléter avec ce qui était vraiment en cause : proxy, réseau...). Solution : (à compléter).
- **T1 incomplète au départ.** La route affichait les messages R1 mais n'enregistrait rien (pas d'`INSERT`) et n'affichait aucun message de succès. Le cas N1-09 (50 couverts, accepté) l'a montré : la base gardait 10 réservations.
 
## Apprentissages
 
 pourquoi la validation doit se faire en PHP et pas seulement dans le navigateur?
 
