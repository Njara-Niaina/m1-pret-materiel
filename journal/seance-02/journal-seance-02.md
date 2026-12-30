# Journal de la séance 2 : PHP à l'ancienne et SQLite

| Champ | Valeur |
|---|---|
| Numéro ETU | ETU003838 |
| Nom et prénom | RAZAFINDRAMANANA Njaraniaina |
| Date | 30 décembre 2026 |
| Durée réelle | 6h |
| Dépôt public | https://github.com/Njara-Niaina/m1-pret-materiel.git |
| Chemin de ce journal | journal/seance-02/journal-seance-02.md |
| Dernier commit | Séance 2 : PHP et SQLite |
| Système et version de PHP | Windows 11 – PHP 8.4.25 (Laravel Herd) |

## 1. Avant de commencer

Auto-évaluation de départ (1 = jamais fait, 4 = je pourrais l'enseigner).           

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 28/12, 21:21 | 1 | Création du schéma SQL, connexion PDO dans inc/db.php et initialisation avec init.php. | Comprendre la connexion entre PHP et SQLite et le fonctionnement de la clé étrangère. | J'ai configuré PDO avec le pilote SQLite et activé les clés étrangères avec PRAGMA foreign_keys = ON. |
| 28/12, 22:21 | 2 | Création de liste.php alimentée par la base de données, affichage des pastilles d'état et gestion de la liste vide. | Récupérer les données depuis la base et afficher correctement les différents états. | J'ai utilisé une requête SELECT avec PDO et des conditions PHP pour afficher les états avec leurs couleurs. |
| 28/12, 22:28 | 3 | Création de formulaire.php avec GET/POST, validation, transaction et redirection. | Comprendre la différence entre GET et POST et vérifier les champs avant l'enregistrement. | J'ai utilisé POST pour envoyer les données, ajouté des contrôles côté serveur et une transaction pour sécuriser l'enregistrement. |
| 28/12, 22:36 | 4 | Création de detail.php avec historique, erreur 404 et bouton Emprunter. | Récupérer le bon équipement et afficher son historique de prêts. | J'ai utilisé l'identifiant transmis dans l'URL et une requête préparée pour récupérer les informations. |
| 30/12, 09:58 | 5 | Création de inc/header.php et inc/footer.php pour factoriser les éléments communs. | Comprendre comment partager les variables entre les fichiers inclus. | J'ai défini les variables nécessaires avant l'inclusion et utilisé require pour charger les fichiers indispensables. |
| 30/12, 10:15 | 6 | Expérimentation sur l'injection SQL et les failles XSS, puis correction des vulnérabilités. | Comprendre comment une saisie utilisateur peut être interprétée comme du SQL ou du JavaScript. | J'ai utilisé les requêtes préparées pour SQL et la fonction htmlspecialchars à travers e() pour sécuriser l'affichage HTML. |
| 30/12, 10:24 | 7 | Réalisation du défi A : retour de prêt. | Mettre à jour simultanément la date de retour et l'état de l'équipement. | J'ai utilisé une transaction pour effectuer les deux modifications et ajouté un contrôle pour empêcher le retour d'un prêt déjà terminé. |

## Questions posées par le TP

### Partie 1

Première puis seconde exécution de php init.php ?

Les deux affichent « Base créée : 4 équipements ». La seconde ne produit pas d'erreur, car schema.sql supprime les tables avec DROP TABLE IF EXISTS avant de les recréer. La base revient à son état initial : les prêts ajoutés entre-temps sont perdus.

**Rôle de PDO::ERRMODE_EXCEPTION ?**

Une erreur SQL lève une exception (PDOException) au lieu d'être silencieuse. On la voit tout de suite et on peut la traiter avec try / catch, par exemple pour annuler une transaction.

**Pourquoi le fichier .sqlite n'est-il pas versionné ?**

Il est généré à partir de schema.sql et init.php. C'est un fichier binaire qui change à chaque écriture, et il peut contenir des données personnelles.

### Partie 2

**Différence entre `<?= ... ?>` et `<?php echo ... ?>` ?**

Aucune sur le résultat : `<?=` est l'écriture courte de `<?php echo`.

**Pourquoi (int) devant $eq['id'] ?**

Pour garantir que la valeur insérée dans l'URL est un entier, et rien d'autre.

### Partie 3

**F5 après un enregistrement ? Et sans redirection ?**

Avec la redirection, F5 recharge seulement la page d'arrivée (GET) : rien n'est renvoyé. Sans redirection, le navigateur proposerait de renvoyer le formulaire (POST). Ici, ce second envoi serait refusé car l'équipement est déjà « Prêté », mais un message d'erreur trompeur s'afficherait.

### Partie 5

**Lignes identiques avant la factorisation ?**

28 (23 pour l'en-tête et la navigation, 5 pour le pied de page). Cette factorisation permet de ne pas répéter les mêmes éléments dans plusieurs pages.

**Différence entre include et require ?**

Si le fichier manque, include affiche un avertissement et le script continue ; require provoque une erreur fatale et le script s'arrête.

**Qu'y a-t-il de fragile dans le partage de variables ?**

header.php dépend de $titre et $page, qui doivent être définies avant l'inclusion, sans que rien ne l'impose. Un oubli ou un nom réutilisé ailleurs provoque des erreurs. header.php dépend aussi de la fonction e() de db.php.

### Partie 6

**Une requête préparée suffit-elle ? Les deux protections sont-elles interchangeables ?**

Non. La requête préparée protège la base contre l'injection SQL ; l'échappement HTML protège le navigateur contre le XSS. Une valeur peut être enregistrée sans danger avec une requête préparée, puis s'exécuter à l'affichage si elle n'est pas échappée. De plus, un nom de colonne ou un sens de tri ne peut pas être passé en paramètre : il faut une liste de valeurs autorisées.

## 3. Tests du formulaire (partie 3)

Pour tester la validation du serveur, ajouter temporairement novalidate à la balise form.

| Test | Résultat attendu | Résultat observé | Conforme ? |
|---|---|---|---|
| Formulaire vide | Liste de toutes les erreurs | Les messages concernant les champs obligatoires s'affichent et les champs restent vides. | Oui |
| E-mail invalide | « L'adresse e-mail n'est pas valide. », saisie conservée | Le message d'erreur s'affiche et l'adresse saisie est conservée. | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas précéder la sortie. » | Le message d'erreur s'affiche et l'enregistrement est refusé. | Oui |
| Prêt valide | Prêt enregistré, équipement « Prêté » | Le prêt est enregistré dans la base et l'état de l'équipement passe à « Prêté ». | Oui |
| F5 après enregistrement | Aucun nouvel envoi | La page d'arrivée est simplement rechargée et aucun nouveau prêt n'est créé. | Oui |
| Équipement déjà prêté (value="2" dans les outils de développement) | « Choisissez un équipement disponible. » | Le serveur refuse l'enregistrement et affiche le message prévu. | Oui |

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation :** `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale (Caméra) :** attendu, la seule ligne CA-007. Observé : seul l'équipement Caméra apparaît dans les résultats.
- **Recherche `' OR '1'='1` :**
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat attendu : les 4 équipements. Observé : avec cette requête précise, le résultat dépend de la construction SQL et la condition ne rend pas nécessairement toutes les lignes. La tentative montre néanmoins le danger de la concaténation.
  - Explication : l'apostrophe peut fermer la chaîne, la saisie peut être interprétée comme du SQL et modifier la condition de recherche.
- **Correction :** `$req = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$req->execute(["%$q%"]);`
- **Résultat après correction :** attendu, « Aucun équipement ». Observé : la saisie est traitée comme une valeur de recherche et non comme une instruction SQL.

### Expérience B : faille XSS

- **Ligne sans échappement :** `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée :** `<script>alert('XSS')</script>`
- **Comportement attendu :** une fenêtre d'alerte à l'ouverture de la fiche. Observé : le navigateur interprète le contenu comme du JavaScript si la valeur est affichée sans protection.
- **Explication :** le navigateur interprète le nom comme du code. Il est stocké en base, donc chaque visiteur de la page est touché.
- **Correction :** `<?= e($pret['emprunteur']) ?>` : le texte doit s'afficher tel quel. Observé : le contenu est affiché comme du texte et le script ne s'exécute plus.

## 5. Journal IA

Outil utilisé : Claude. Pour les parties 2 à 7, des fichiers ou blocs de code complets ont été fournis par l'IA.

| N° | Partie / niveau | Prompt envoyé (résumé) | Réponse fournie (résumé) |
|---|---|---|---|
| 1 | 1 / 1 | Guide pour la connexion PDO | Explication et exemple avec MySQL |
| 2 | 1 / 1 | Code de db.php à trous | Les trous remplis (SQLite) et explications |
| 3 | 1 / 1 | Code de init.php à trous | exec et fetchColumn |
| 4 | 2 / 1 | Code de liste.php à trous, puis HTML de la séance 1 | explication de la code liste.php et ce qui doit etre remplis  |
| 5 | 3 / 2 | Cahier des charges et HTML du formulaire | explication de la code formulaire.php et ce qui doit etre remplis  |
| 6 | 4 / 2 | Cahier des charges et HTML du détail | explication de la code detail.php et ce qui doit etre remplis |
| 7 | 5 / 2 | Consigne de factorisation | header.php, footer.php et modifications |
| 8 | 6 / 2 | Consigne des deux failles | Code vulnérable, corrections et explications |
| 9 | 7 / 3 | Liste des défis | Défi A conseillé, retour.php et bouton |

Pour chaque échange :

- **Essai seul avant le prompt :** J'ai d'abord essayé de comprendre les consignes et de compléter les codes à partir de mes connaissances. Pour certaines parties, j'ai eu besoin d'aide, surtout pour PDO, les requêtes préparées et les transactions.
- **Réponse rejetée ou modifiée, avec la raison :** J'ai adapté certaines réponses pour qu'elles correspondent à SQLite et à la structure de mon projet. J'ai également vérifié les noms des fichiers, les variables et les requêtes avant de conserver les propositions.
- **Vérification effectuée :** J'ai exécuté les fichiers PHP dans mon environnement local, vérifié les données dans SQLite et contrôlé les résultats affichés dans le navigateur.
- **Apprentissage, avec mes mots :** J'ai compris que l'IA peut aider à trouver une solution et expliquer du code, mais qu'il faut toujours vérifier et comprendre ce qu'elle propose avant de l'utiliser.

## 6. Erreurs et corrections

| Message d'erreur exact (fichier, ligne) | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur bloquante relevée pendant les tests finaux. | Quelques difficultés de compréhension concernant la connexion PDO, les requêtes et les relations entre les tables. | Vérification de la configuration et correction du code à partir des explications et des tests. | Lire les messages d'erreur, vérifier les chemins des fichiers et tester progressivement chaque partie. |

## 7. Défi de niveau 3

- **Défi choisi :** A, retour de prêt.
- **Démarche :** retour.php n'accepte que POST et vérifie que le prêt est en cours. Une transaction renseigne la date de retour effective et remet l'équipement à « Disponible », puis redirige vers la fiche. Un bouton est affiché dans l'historique pour les prêts en cours.
- **Résultat :** Le retour d'un prêt en cours permet de renseigner la date de retour effective et de remettre l'équipement à l'état « Disponible ». Après l'opération, la fiche affiche les informations mises à jour. Le bouton de retour n'est plus disponible pour un prêt déjà terminé.
- **Limites :** pas de protection CSRF ni d'authentification ; la date de retour est toujours celle du jour.

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun :**

GET sert à demander ou afficher des informations. Par exemple, afficher la fiche d'un équipement avec son identifiant dans l'URL. POST sert à envoyer des données au serveur, par exemple pour enregistrer un nouveau prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Une requête préparée permet de séparer le code SQL des valeurs envoyées par l'utilisateur. Cela évite qu'une saisie soit interprétée comme une instruction SQL et protège contre les injections SQL.

**3. Rôle de htmlspecialchars, et faille évitée :**

htmlspecialchars transforme les caractères spéciaux HTML en entités. Cela empêche le navigateur d'interpréter une saisie utilisateur comme du code HTML ou JavaScript et protège contre les failles XSS.

**4. Pourquoi rediriger après un POST réussi ?**

Pour éviter que le formulaire soit renvoyé lorsqu'on actualise la page avec F5. Après l'enregistrement, le navigateur est redirigé vers une page en GET.

**5. Différence entre include et require :**

include affiche un avertissement si le fichier n'existe pas, mais le programme continue. require arrête l'exécution du programme si le fichier est introuvable. J'utilise require pour les fichiers indispensables au fonctionnement de l'application.

**6. Deux défauts de l'organisation actuelle du code :**

- Les requêtes SQL sont directement mélangées avec le HTML dans les pages, ce qui rend le code moins facile à organiser et à maintenir.
- Certaines fonctions et valeurs, comme la correspondance entre les états et les couleurs, sont répétées dans plusieurs fichiers.

## 9. Bilan

- **Une notion maintenant claire :** Le fonctionnement des requêtes préparées avec PDO et leur importance pour protéger une application contre les injections SQL.
- **Une notion encore floue :** La gestion des transactions et la manière de bien organiser le code PHP pour séparer les traitements de l'affichage.
- **Une ligne que je ne saurais pas expliquer (fichier, ligne) :** La ligne `$pdo->beginTransaction();` dans formulaire.php, notamment son fonctionnement avec commit() et rollBack().
- **Part du travail assistée par l'IA :** Environ 60 %. L'IA m'a aidé pour plusieurs fichiers et explications, mais j'ai également réalisé des configurations, des tests et des adaptations.
- **Trois répétitions ou défauts pour la séance 3 :**
  1. Le SQL est mélangé au HTML dans les pages.
  2. La correspondance état / couleur est répétée dans liste.php et detail.php.
  3. Les valeurs d'état (« Disponible », « Prêté ») sont écrites en dur à plusieurs endroits.

- **Question à poser en début de séance 3 :** Comment mieux organiser une application PHP en séparant les requêtes SQL, les traitements et l'affichage pour éviter les répétitions et faciliter la maintenance ?

| Compétence (après la séance) | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |