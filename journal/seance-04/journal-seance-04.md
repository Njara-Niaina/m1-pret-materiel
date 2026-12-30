# Journal de la séance 4 : MVC fait maison

| Information | Valeur |
|---|---|
| Numéro ETU | À renseigner |
| Nom et prénom | À confirmer |
| Date | 30 décembre 2026 |
| Durée réelle | Non chronométrée ; à compléter |
| Dépôt public | https://github.com/Njara-Niaina/m1-pret-materiel |
| Chemin du journal | `journal/seance-04/journal-seance-04.md` |
| Dernier commit avant ce travail | `19b3dba` |
| Système et PHP | Windows, PHP 8.4.25 CLI, 64 bits |

## 1. Avant de commencer

### Auto-évaluation de départ

À compléter de mémoire par l'étudiant. Les niveaux ne sont pas cochés par l'IA.

| Compétence | Niveau (1 à 4) |
|---|---|
| Lire une requête HTTP (méthode, chemin) | À compléter |
| Écrire une expression régulière simple | À compléter |
| Organiser du code en plusieurs fichiers | À compléter |
| Utiliser les fonctions de mise en tampon (`ob_start`) | À compléter |
| Notions de sécurité d'un serveur web | À compléter |

### Trois limites constatées à la séance 3

1. Les actions étaient des fonctions globales.
2. Les requêtes SQL se trouvaient dans les actions.
3. La validation et l'affichage du formulaire restaient étroitement liés.

Cette séance traite ces trois limites avec des classes de modèles, des contrôleurs et des vues séparés.

## 2. Journal des étapes

Heures non relevées ; l'ordre et les résultats sont consignés ci-dessous.

| Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|
| Mise en place | Vérification de l'arborescence existante de `seance-04/`. | Plusieurs classes demandées étaient présentes mais vides, et les routes/helpers étaient encore copiés de la séance 3. | Remplacement progressif par les composants MVC et le chargement automatique. |
| 1 — Modèles | Écriture de `Database`, `Equipement` et `Pret`, avec requêtes préparées et règles de prêt. | Les règles de validation et la mise à jour des deux tables doivent rester cohérentes. | Validation dans `Pret::valider()` et transaction dans `Pret::enregistrer()` / `Pret::rendre()`. |
| 2 — Chargement | Ajout de l'autoloader `App\...`, du point d'entrée et de `Request`. | Les chemins de classes doivent suivre leur namespace et leur nom de fichier. | Correspondance namespace/dossier dans `app/autoload.php`. |
| 3 — Contrôleurs et routeur | Création du routeur objet et des contrôleurs Accueil, Equipement et Pret. | Gérer les paramètres capturés et distinguer 404 de 405. | Appel de la méthode du contrôleur avec les captures converties en entier et réponse d'erreur via le contrôleur de base. |
| 4 — Tests modèles | Création de tests sur une base SQLite temporaire, hors de la base réelle. | Une assertion dépendait de l'ordre des groupes SQL par état. | Comparaison des comptes par clé, sans dépendre de l'ordre de retour de SQLite. |
| 5 — Séparation | Ajout de la durée maximale de 14 jours et vérification des dépendances des modèles, contrôleurs et vues. | Vérifier les règles d'architecture sans confondre SQL d'initialisation et SQL des pages. | Recherches ciblées dans `app/Models`, `app/Controllers` et `app/Views`. |

### Questions de la partie 1

**Que signifie `static` devant une méthode ? Pourquoi conserver la connexion dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

`static` permet d'appeler une méthode sur la classe sans créer d'objet. La propriété statique de `Database` garde une connexion partagée pendant la requête afin de ne pas ouvrir une nouvelle connexion à chaque appel. `self::` accède à un membre statique de la classe ; `$this->` accède à un membre de l'objet courant.

### Questions de la partie 2

**Quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

PHP appelle le chargeur lorsqu'une classe est utilisée mais n'a pas encore été chargée. Si le chemin calculé ne mène pas au fichier attendu, la classe ne sera pas définie et PHP déclenchera une erreur « class not found » au moment de son utilisation.

### Questions de la partie 3

**Pourquoi `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

`erreur()` est publique afin que le routeur puisse l'appeler pour les chemins inconnus ou les méthodes non autorisées. La validation dans le modèle centralise les règles métier, les rend testables sans navigateur et évite de les répéter dans les contrôleurs.

## 3. Tests du routeur

| Test | Résultat observé | Conforme ? |
|---|---:|---|
| `GET /` | 200 | Oui |
| `GET /equipements/` | 200 | Oui |
| `GET /equipements/3?q=x` | 200 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `POST /equipements` | 405, `Allow: GET` | Oui |
| `GET /prets/3/retour` | 405 | Oui |
| `POST /prets/1/retour` (prêt déjà rendu) | 404 | Oui |
| `GET /index.php` | 404 | Oui |
| `GET /liste.php` | 301 | Oui |
| `GET /detail.php?id=3` | 301 | Oui |
| `POST /prets/nouveau` avec données invalides | 200, formulaire réaffiché | Oui |
| `POST /prets/nouveau` avec données valides | 302 vers `/equipements/3` | Oui |
| `POST /prets/4/retour` après création du prêt | 302 vers `/equipements/3` | Oui |
| `GET /equipements/3` après retour | 200 | Oui |

Les chemins sous `app/` et `src/` testés directement sous le serveur public répondent 404.
Après le test HTTP du cycle prêt/retour, `php init.php` a restauré la base aux quatre équipements de test.

### Tests sans navigateur

`php tests/modeles.php` a exécuté 14 vérifications : liste avec/sans recherche, identifiants existant et absent, disponibilité, nombre par état, validation valide/invalide, limite de 14 jours, enregistrement, état de l'équipement et retour. Résultat : **14 vérifications, 0 échec**.

Les vues, le rendu HTML, la navigation et les réponses HTTP ne sont pas couverts par ce script de modèles : ils nécessitent des tests d'intégration HTTP ou navigateur.

## 4. Mesure de la séparation

### Expérience A — règle des 14 jours

La règle métier est dans `app/Models/Pret.php`, dans `Pret::valider()`. Son test de non-régression est dans `tests/modeles.php` ; ces deux fichiers portent le changement et sa vérification. La règle rejette une durée supérieure à 14 jours.

Dans l'application de séance 2, la validation était dans `formulaire.php` avec le traitement et l'affichage. Une condition aurait pu y être ajoutée dans un seul fichier, mais la règle aurait été moins isolée et plus difficile à tester indépendamment. Ici le modèle applique la règle et le script la vérifie sans navigateur.

### Expérience B — dépendances

Recherches effectuées dans `app/Controllers`, `app/Views` et `app/Models` :

- Aucune référence à `Database` dans les contrôleurs et les vues.
- Aucun HTML/affichage dans les modèles.
- Aucune lecture de `$_GET` ou `$_POST` dans les modèles et les vues.

Résultat : les recherches n'ont trouvé aucune violation de ces règles.

## 5. Journal IA

### Échange n° 1

- **Partie / niveau :** Séance 4, réalisation du MVC et des tests.
- **Essai seul avant le prompt :** Durée non relevée ; le dépôt contenait l'arborescence, mais plusieurs fichiers de classe et le script de test étaient vides.
- **Prompt envoyé :** « maitenant fait ceci », avec le cahier des charges complet de la séance 4.
- **Réponse retenue :** Implémentation de la connexion PDO, des modèles, du chargeur automatique, des contrôleurs, du routeur objet et des tests isolés.
- **Réponse rejetée ou modifiée :** Une première assertion de test supposait un ordre particulier des groupes SQL ; elle a été remplacée par une comparaison indépendante de l'ordre.
- **Vérification :** `php -l` sur les fichiers PHP, `php tests/modeles.php`, `php init.php`, tests HTTP, et recherches des dépendances interdites.
- **Apprentissage :** Un test doit vérifier le résultat fonctionnel sans supposer un ordre que la requête ne garantit pas.

## 6. Erreurs et corrections

| Message / constat | Cause | Correction | Prévention |
|---|---|---|---|
| `ÉCHEC - nombreParEtat() compte les équipements par état` | Le test comparait strictement deux tableaux dont les clés pouvaient arriver dans un ordre différent. | Vérification du nombre et de la valeur de chaque clé séparément. | Ne pas dépendre de l'ordre SQL sans clause `ORDER BY`. |

## 7. Défi de niveau 3

- **Défi choisi :** Aucun.
- **Démarche :** Non réalisé.
- **Résultat / captures :** Aucun.
- **Limites constatées :** Sans objet.

## 8. Auto-évaluation finale — à faire sans IA

La consigne demande des réponses personnelles, rédigées de mémoire sans IA. Cette section reste donc à compléter par l'étudiant.

1. Rôle du modèle, de la vue et du contrôleur : À compléter sans IA.
2. Deux règles de dépendance entre ces éléments : À compléter sans IA.
3. Rôle du chargeur automatique et correspondance classe/fichier : À compléter sans IA.
4. Pourquoi tester un modèle sans navigateur : À compléter sans IA.
5. Différence entre méthode `static` et méthode d'instance : À compléter sans IA.
6. Deux limites de ce MVC fait maison : À compléter sans IA.

## 9. Bilan

- **Une notion maintenant claire :** À compléter par l'étudiant.
- **Une notion encore floue :** À compléter par l'étudiant.
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :** À compléter par l'étudiant.
- **Part du travail assistée par l'IA :** À estimer honnêtement par l'étudiant.
- **Trois éléments qu'une bibliothèque pourrait fournir :** routage, abstraction de requête HTTP, rendu de gabarits.

### Niveau perçu après la séance

À cocher par l'étudiant sans assistance :

| Compétence | Niveau (1 à 4) |
|---|---|
| Lire une requête HTTP (méthode, chemin) | À compléter |
| Écrire une expression régulière simple | À compléter |
| Organiser du code en plusieurs fichiers | À compléter |
| Utiliser les fonctions de mise en tampon (`ob_start`) | À compléter |
| Notions de sécurité d'un serveur web | À compléter |

## 10. Liste de contrôle avant rendu

- [x] `php init.php` initialise la base ; le serveur PHP et les routes ont été testés.
- [x] Les classes sont rangées dans les namespaces et chargées par l'autoloader.
- [x] Pas de SQL dans les contrôleurs/vues ni de HTML/`$_GET`/`$_POST` dans les modèles.
- [x] La validation métier est dans `Pret::valider()` ; la limite de 14 jours est testée.
- [x] Les routes principales conservent les adresses et codes attendus.
- [x] `php tests/modeles.php` : 14 vérifications réussies sur la base temporaire.
- [x] Création et retour d'un prêt vérifiés par HTTP, puis base réinitialisée.
- [x] Les expériences de séparation et d'audit sont consignées ci-dessus.
- [ ] Numéro ETU à renseigner.
- [ ] Captures d'écran réelles à ajouter dans `journal/seance-04/captures/`.
- [x] Sources et journal versionnés ; commit, push et tag `seance-04` réalisés.
