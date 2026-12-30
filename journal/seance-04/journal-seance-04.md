# Journal de la séance 4 : MVC fait maison

| Information | Valeur |
|---|---|
| Numéro ETU | ETU 003838 |
| Nom et prénom | RAZAFINDRAMANANA Njaraniaina |
| Date | 30 décembre 2026 |
| Durée réelle | 6h30|
| Dépôt public | https://github.com/Njara-Niaina/m1-pret-materiel |
| Chemin de ce journal | `journal/seance-04/journal-seance-04.md` |
| Dernier commit | Rendu seance-04|
| Système et version de PHP | Windows, PHP 8.4.25  |

---

## 1. Avant de commencer

Auto-évaluation de départ : à cocher de mémoire par l'étudiant. Les cases ne sont pas remplies par l'IA.

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, static) | ☐ | ☐ | ☒| ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☒| ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒| ☐ |
| Écrire un test automatisé simple | ☐ | ☒| ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒| ☐ | ☐ | ☐ |

### Limites de la séance 3 que la séance 4 devait traiter

1. Les actions étaient des fonctions globales : remplacées par des classes de contrôleurs.
2. Les requêtes SQL se trouvaient dans les actions : déplacées dans les modèles.
3. La validation et l'affichage du formulaire étaient liés : validation métier déplacée dans `Pret::valider()`, affichage laissé dans les vues.

## 2. Journal des étapes

Heures non relevées ; l'ordre de réalisation est résumé ci-dessous.

| Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|
| 1 — Modèles | Écriture de `Database`, `Equipement` et `Pret`, avec requêtes préparées et règle des 14 jours. | Garder les changements de prêt et d'état d'équipement cohérents. | Validation dans le modèle `Pret` et mise à jour des tables dans une transaction. |
| 2 — Chargement | Ajout de l'autoloader, des namespaces, de `Request` et adaptation du point d'entrée. | Faire correspondre namespace, dossier et nom de fichier. | Le chargeur convertit le namespace `App\...` en chemin sous `app/`. |
| 3 — Contrôleurs et routeur | Création du routeur objet et des contrôleurs Accueil, Equipement et Pret. | Paramètres capturés et distinction entre 404 et 405. | Le routeur instancie le contrôleur associé et transmet les captures converties en entier. |
| 4 — Vues et routes | Reprise des vues de séance 3 et branchement des mêmes routes. | Maintenir les anciennes réponses tout en séparant les couches. | Les contrôleurs coordonnent Request, modèles et vues ; les vues restent sans accès aux données. |
| 5 — Tests modèles | Écriture de `tests/modeles.php` sur une base SQLite temporaire. | Une assertion supposait un ordre des résultats d'agrégation SQL. | Vérification des valeurs par clé, indépendamment de l'ordre des groupes. |
| 6 — Vérifications | Tests HTTP, audit des dépendances, initialisation et retour de la base aux données initiales. | S'assurer que les tests n'altèrent pas la vraie base. | Tests unitaires sur une base temporaire ; `php init.php` après le test du cycle HTTP. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

`static` permet d'appeler une méthode sur la classe sans créer d'objet. La propriété statique garde une connexion PDO partagée pendant la requête. `self::` accède à un membre statique de la classe ; `$this->` accède à un membre de l'objet courant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

PHP appelle le chargeur lorsqu'une classe est utilisée mais n'a pas encore été chargée. Si le chemin calculé ne correspond pas à un fichier valide, la classe ne sera pas définie et son utilisation déclenchera une erreur « class not found ».

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

`erreur()` est publique afin que le routeur puisse l'appeler pour afficher les erreurs 404 et 405. La validation dans le modèle centralise les règles métier et permet de les tester sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

Le test de modèle ne vérifie pas le rendu HTML, la navigation, le comportement des contrôleurs ni les codes HTTP. Ces parties nécessitent des tests d'intégration HTTP ou des tests dans un navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

Deux fichiers portent la règle et sa vérification : `app/Models/Pret.php` contient la règle dans `valider()`, et `tests/modeles.php` vérifie qu'un prêt de plus de 14 jours est refusé. En séance 2, la condition aurait été ajoutée à `seance-02/formulaire.php`, où validation et traitement étaient regroupés. Le changement aurait touché un fichier, mais aurait été moins isolé et plus difficile à tester indépendamment.

## 3. Résultats des tests et audit des dépendances

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et réussies | 14 écrites, 14 réussies, 0 échec | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | Oui |
| `grep -rnE "echo \| <html \| <div" app/Models` | Aucun résultat | Oui |
| Recherche de `$_GET` et `$_POST` dans `app/Models` et `app/Views` | Aucun résultat | Oui |
| Routes séance 3 (codes 200, 404, 405, 302) | Pages valides : 200 ; ressources inconnues : 404 ; méthode incorrecte : 405 ; prêt/retour valides : 302 | Oui |

Les vérifications de modèles couvrent la liste avec et sans recherche, l'identifiant présent/absent, les équipements disponibles, les états, la validation, la durée maximale, l'enregistrement du prêt et le retour. Le test utilise une base temporaire, distincte de `data/pret.sqlite`.

Tests HTTP complémentaires : GET `/`, `/equipements`, `/equipements/3?q=x` et `/prets/nouveau` ont répondu 200 ; `/equipements/999`, `/equipements/abc` et `/index.php` ont répondu 404 ; POST `/equipements` et GET `/prets/3/retour` ont répondu 405. L'ancien `/liste.php` et `/detail.php?id=3` répondent 301. Le cycle de création puis de retour a répondu 302 vers `/equipements/3`, puis GET de la fiche a répondu 200. La base a ensuite été réinitialisée.

## 4. Expérience A : modifier une règle de gestion

- **Règle ajoutée et fichiers modifiés :** prêt limité à 14 jours ; `app/Models/Pret.php` pour la validation métier et `tests/modeles.php` pour le test de la limite.
- **Même modification dans la séance 2 :** condition à ajouter dans `seance-02/formulaire.php`, qui regroupait validation, traitement et affichage.
- **Conclusion :** la séparation permet de modifier la règle dans le modèle et de la tester sans passer par le contrôleur, les vues ou le navigateur.

## 5. Journal IA

### Échange n° 1

- **Partie / niveau :** Séance 4, réalisation du MVC et des tests.
- **Essai seul avant le prompt (durée, résultat) :** Durée non relevée ; plusieurs classes et le script de test étaient vides dans l'arborescence existante.
- **Prompt envoyé :** « maitenant fait ceci », avec le cahier des charges de la séance 4.
- **Réponse retenue (résumé) :** Implémentation de la connexion PDO, des modèles, de l'autoloader, du routeur, des contrôleurs et des tests de modèles.
- **Réponse rejetée ou modifiée, avec la raison :** Une assertion supposait un ordre particulier des groupes SQL ; elle a été rendue indépendante de l'ordre, car la requête ne garantissait pas cet ordre.
- **Vérification effectuée :** Lint PHP, `php tests/modeles.php`, `php init.php`, tests HTTP et recherches des dépendances interdites.
- **Apprentissage :** Une assertion ne doit pas dépendre d'un ordre que la requête ne garantit pas.

### Échange n° 2

- **Partie / niveau :** Mise en forme du journal de séance 4.
- **Essai seul avant le prompt (durée, résultat) :** Non relevé.
- **Prompt envoyé :** « voici le model pour e journal », avec le modèle demandé.
- **Réponse retenue (résumé) :** Réorganisation du journal selon le modèle fourni et report des résultats vérifiés.
- **Réponse rejetée ou modifiée, avec la raison :** Les auto-évaluations demandées « sans IA » et les réponses personnelles restent à compléter par l'étudiant ; elles ne sont pas inventées.
- **Vérification effectuée :** Comparaison des rubriques avec le modèle fourni et vérification des informations déjà testées.
- **Apprentissage :** Distinguer les résultats techniques mesurés des réponses personnelles demandées sans IA.

## 6. Erreurs et corrections

| Message d'erreur / constat | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `ÉCHEC - nombreParEtat() compte les équipements par état` | Le test comparait strictement des tableaux dont les clés pouvaient arriver dans un ordre différent. | Vérifier le nombre et la valeur de chaque clé séparément. | Ne pas supposer l'ordre des groupes SQL sans `ORDER BY`. |

## 7. Défi de niveau 3

- **Défi choisi (A, B, C ou D) :** Aucun.
- **Démarche suivie :** Sans objet.
- **Résultat (captures) :** Aucun défi choisi ; pas de capture.
- **Limites constatées :** Sans objet.

## 8. Auto-évaluation finale — à faire sans IA

Répondre de mémoire, sans assistance :

1. Rôle du modèle, de la vue et du contrôleur : Le modèle gère les données et les règles métier. La vue s'occupe de l'affichage des informations à l'utilisateur. Le contrôleur reçoit les demandes, fait appel aux modèles et transmet les données à la vue.
2. Deux règles de dépendance entre modèle, vue et contrôleur :  La vue ne doit pas accéder directement à la base de données,le modèle ne doit pas dépendre de la vue ni gérer l'affichage HTML.
3. Rôle du chargeur automatique et association classe/fichier :Le chargeur automatique permet à PHP de retrouver et charger les classes sans utiliser plusieurs instructions require manuellement. Le namespace et le nom de la classe permettent de retrouver le fichier correspondant dans le bon dossier.
4. Pourquoi tester un modèle sans navigateur : Cela permet de vérifier directement les règles métier et les traitements des données sans devoir ouvrir l'application dans un navigateur. Les tests sont ainsi plus rapides et plus faciles à répéter.
5. Différence entre méthode `static` et méthode d'instance, avec un exemple de chaque : Une méthode static appartient à la classe et peut être appelée sans créer un objet, par exemple Database::connecter(). Une méthode d'instance nécessite de créer un objet, par exemple $pret->valider().
6. Deux limites de ce MVC fait maison : Il faut développer soi-même plusieurs fonctionnalités comme le routage et le chargement des classes,il ne propose pas automatiquement toutes les fonctionnalités de sécurité et les outils intégrés d'un framework PHP

## 9. Bilan

- **Une notion maintenant claire :La séparation entre le modèle, la vue et le contrôleur permet d'avoir un code mieux organisé et plus facile à maintenir.
- **Une notion encore floue :Le fonctionnement avancé des namespaces et du chargement automatique des classes.
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :Certaines instructions de l'autoloader dans app/autoload.php, notamment la conversion du namespace en chemin de fichier.
- **Part du travail assistée par l'IA (estimation en 50%): L'IA m'a aidé pour plusieurs fichiers et explications, mais j'ai également réalisé des configurations, des tests et des adaptations.
- **Trois éléments qu'une bibliothèque pourrait fournir :** routage ; abstraction de requête HTTP ; rendu de gabarits.
- **Question à poser en début de séance 5 :Comment utiliser un framework PHP pour organiser une application MVC et faciliter le développement ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, static) | ☐ | ☐ | ☒| ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒| ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒| ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒| ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒| ☐ | ☐ |

