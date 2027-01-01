# Journal de la séance 3 : point d'entrée unique et routage

| Champ | Valeur |
|---|---|
| Numéro ETU | ETU003838 |
| Nom et prénom | RAZAFINDRAMANANA Njaraniaina |
| Date | 30/12/2026 |
| Durée réelle | 5h30|
| Dépôt public | https://github.com/Njara-Niaina/m1-pret-materiel |
| Chemin de ce journal | journal/seance-03/journal-seance-03.md |
| Dernier commit | Séance 3 : architecture et routage PHP |
| Système et version de PHP | Windows 11 / PHP : 8.4 |

---

## 1. Avant de commencer (3 min)

### Auto-évaluation de départ

| Compétence | 1 | 2 | 3 | 4 |
|---|:---:|:---:|:---:|:---:|
| Lire une requête HTTP (méthode, chemin) |  | ☒ |  |  |
| Écrire une expression régulière simple | ☒ |  |  |  |
| Organiser du code en plusieurs fichiers |  | ☒ |  |  |
| Utiliser les fonctions de mise en tampon (ob_start) | ☒ |  |  |  |
| Notions de sécurité d'un serveur web |  | ☒ |  |  |

### Les trois défauts de la séance 2

1. Les différentes pages PHP contenaient à la fois les traitements, les requêtes SQL et le code HTML, ce qui rendait le code difficile à organiser et à maintenir.

2. Plusieurs pages pouvaient être accessibles directement depuis le navigateur, ce qui rendait la gestion des adresses et des méthodes HTTP moins centralisée.

3. Certains codes étaient répétés dans plusieurs fichiers, notamment la connexion à la base de données et les éléments communs de la mise en page.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 1 | Partie 1 | Préparation du projet et compréhension de l'architecture avec un point d'entrée unique. | Comprendre le rôle du dossier public et la nouvelle organisation des fichiers. | J'ai étudié le rôle de chaque dossier et compris que public devait être la racine du serveur. |
| 2 | Partie 2 | Création de routes.php et router.php. Complétion des expressions régulières et du fonctionnement du routeur. | Comprendre preg_match(), les paramètres capturés et l'opérateur ... | J'ai étudié le fonctionnement de preg_match() et utilisé array_map('intval') pour convertir les identifiants. |
| 3 | Partie 2 | Création des actions provisoires et branchement du routeur dans public/index.php. | Faire correspondre les méthodes HTTP et les chemins aux bonnes actions. | J'ai organisé les routes dans un tableau et utilisé la fonction repartir() pour sélectionner l'action correspondante. |
| 4 | Partie 3 | Création des helpers, de la connexion à la base de données et des templates. | Séparer les traitements PHP de la présentation HTML. | J'ai regroupé les fonctions communes dans helpers.php, les traitements dans actions.php et les affichages dans templates/. |
| 5 | Partie 3 et 4 | Migration des pages de la séance 2 et tests des différentes routes avec le navigateur et curl. | Vérifier les erreurs 404, 405 et les paramètres des adresses. | J'ai utilisé les expressions régulières et les méthodes HTTP pour contrôler les requêtes. |
| 6 | Partie 5 et 6 | Expérience sur l'exposition de la base SQLite et réalisation du défi B avec les sessions PHP. | Comprendre les risques liés à l'exposition des fichiers sensibles et le fonctionnement des sessions. | J'ai remis la base dans data/ et utilisé $_SESSION pour afficher un message de confirmation une seule fois. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre /equipements et /equipements/ avant et après rtrim ? Pourquoi public/ est-il passé en racine du serveur plutôt que seance-03/ ?**

Réponse :

Avant l'utilisation de rtrim(), les chemins /equipements et /equipements/ étaient considérés comme deux chemins différents. Le premier ne contient pas de slash à la fin, tandis que le deuxième en contient un.

Après l'utilisation de rtrim(), le slash final est supprimé et les deux chemins deviennent identiques. Cela permet d'éviter les problèmes de correspondance entre les routes.

Le dossier public/ est devenu la racine du serveur pour que seuls les fichiers nécessaires à l'accès depuis le navigateur soient accessibles. Les autres fichiers de l'application, comme les fichiers de configuration, les templates et la base de données, restent protégés en dehors de ce dossier.

**Partie 2 : que signifie l'opérateur ... dans $action(...) ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

Réponse :

L'opérateur ... permet de décomposer un tableau pour transmettre ses éléments comme arguments individuels à une fonction.

La différence entre 404 et 405 est que le code 404 signifie que le chemin demandé n'existe pas, alors que le code 405 signifie que le chemin existe mais que la méthode HTTP utilisée n'est pas autorisée.

La conversion des paramètres en entiers permet de transmettre des identifiants sous forme de nombres plutôt que de chaînes de caractères. Cela facilite leur utilisation dans les traitements et les requêtes SQL.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

Réponse :

Un seul fichier PHP est accessible directement depuis le navigateur : public/index.php.

Les anciennes pages contenaient généralement les traitements PHP, les requêtes SQL et le code HTML. Ces éléments sont maintenant séparés. Les traitements sont regroupés dans actions.php, les fonctions communes dans helpers.php et les affichages dans les templates. La mise en page commune est définie une seule fois dans layout.php.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

Réponse :

Les fichiers sensibles comme les fichiers de configuration, les mots de passe et les bases de données doivent être placés en dehors du dossier public. Cela permet d'éviter leur accès direct depuis le navigateur et de protéger les informations importantes de l'application.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| GET / | 200 OK | Oui |
| GET /equipements/ | 200 OK | Oui |
| GET /equipements/3?q=x | 200 OK | Oui |
| GET /equipements/999 | 404 Not Found | Oui |
| GET /equipements/abc | 404 Not Found | Oui |
| POST /equipements | 405 Method Not Allowed | Non (attendu : 404) |
| GET /prets/3/retour | 405 Method Not Allowed | Oui |
| POST /prets/1/retour (prêt déjà rendu) | 404 Not Found | Non (attendu : 409) |
| GET /index.php | 404 Not Found | Oui |

Les tests permettent de vérifier que le routeur distingue les chemins existants, les chemins inexistants et les méthodes HTTP non autorisées. Deux résultats diffèrent de l'attendu : `POST /equipements` renvoie 405 car le chemin existe pour GET, et le retour d'un prêt déjà rendu renvoie 404 au lieu de 409. Pour ce dernier test, l'identifiant 1 correspond à un prêt déjà rendu dans la base utilisée.

---

## 4. Expérience de la partie 5 : exposer la base

**Adresse testée et code obtenu pour /pret.sqlite avec la base dans public/ :**

Résultat attendu : le fichier SQLite devient accessible depuis le navigateur. Le navigateur peut proposer son téléchargement ou afficher un contenu binaire illisible. Code HTTP à relever pendant le test.

**Codes obtenus pour /src/db.php, /templates/layout.php, /data/pret.sqlite avec la base remise dans data/ :**

Résultat attendu :

- /src/db.php : 404.
- /templates/layout.php : 404.
- /data/pret.sqlite : 404.

**Explication du risque :**

Si la base de données est placée dans le dossier public, une personne peut potentiellement accéder directement au fichier depuis le navigateur et récupérer les données qu'il contient.

**Règle d'architecture retenue :**

Tous les fichiers sensibles doivent être conservés en dehors du dossier public. Le serveur web doit uniquement exposer les fichiers nécessaires au fonctionnement de l'application.

---

## 5. Journal IA

### Échange n° 1

**Partie / niveau :** Partie 2 – Niveau 1, routeur.

**Essai seul avant le prompt (durée, résultat) :**

J'ai essayé de comprendre les expressions régulières et de compléter les trous du routeur. J'avais des difficultés à comprendre comment récupérer l'identifiant dans le chemin et le transmettre à une fonction.

**Prompt envoyé :**

« Guide-moi pour compléter la table des routes et le routeur PHP. Explique-moi le fonctionnement des expressions régulières, preg_match(), array_shift() et de l'opérateur ... »

**Réponse retenue (résumé) :**

J'ai retenu l'utilisation de [0-9]+ pour capturer les identifiants numériques, preg_match() pour vérifier les chemins et array_map('intval') pour convertir les paramètres en entiers.

**Réponse rejetée ou modifiée, avec la raison :**

J'ai adapté certains éléments du code pour respecter l'organisation de mon projet et les noms des fonctions demandées dans le TP.

**Vérification effectuée :**

J'ai relu le code et vérifié les chemins /equipements/3 et /equipements/abc ainsi que les méthodes HTTP.

**Apprentissage (une phrase, avec vos mots) :**

J'ai compris qu'un routeur permet de centraliser les adresses de l'application et d'appeler automatiquement la bonne fonction selon la méthode HTTP et le chemin demandé.

### Échange n° 2

**Partie / niveau :** Partie 3 – Niveau 2, migration de l'application.

**Essai seul avant le prompt (durée, résultat) :**

J'ai essayé de répartir les fichiers et les traitements de la séance 2 dans la nouvelle architecture, mais j'avais des difficultés à savoir où placer les fonctions communes, les requêtes SQL et le code HTML.

**Prompt envoyé :**

« Guide-moi pour migrer mon application PHP de prêt de matériel vers une architecture avec src/, templates/ et public/. Donne-moi les fichiers à créer et explique leur rôle. »

**Réponse retenue (résumé) :**

J'ai retenu la séparation entre les actions qui effectuent les traitements, les helpers qui regroupent les fonctions communes, les templates qui affichent les pages et le fichier index.php qui sert de point d'entrée unique.

**Réponse rejetée ou modifiée, avec la raison :**

J'ai prévu de vérifier les noms des colonnes SQL et de conserver les validations de mon ancienne application afin d'éviter les erreurs liées aux différences entre le code proposé et ma base de données.

**Vérification effectuée :**

J'ai vérifié l'organisation des fichiers, les liens des pages, les formulaires et les requêtes vers la base SQLite.

**Apprentissage (une phrase, avec vos mots) :**

J'ai appris qu'il est important de séparer la logique métier de la présentation pour rendre une application plus facile à comprendre, à corriger et à maintenir.

---

## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur exacte à reporter sans message relevé.|

---

## 7. Défi de niveau 3 (si réalisé)

**Défi choisi :** B – Message de confirmation.

**Démarche suivie :**

J'ai utilisé les sessions PHP pour conserver temporairement un message de confirmation après l'enregistrement d'un prêt ou le retour d'un équipement.

Dans les actions d'enregistrement et de retour, j'ai ajouté une variable $_SESSION['flash'] contenant le message à afficher.

Dans le fichier layout.php, j'ai ajouté un bloc qui vérifie la présence du message, l'affiche puis le supprime avec unset().

**Résultat :**

Après l'enregistrement d'un prêt, un message de confirmation est affiché. Le même principe est utilisé après le retour d'un équipement. Le message disparaît après son premier affichage.



**Limites constatées :**

Le système de confirmation est simple et utilise une seule variable de session. Il pourrait être amélioré pour gérer plusieurs types de messages, notamment les messages d'erreur et d'avertissement.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout.**

Le point d'entrée unique est un fichier qui reçoit toutes les requêtes de l'application et les transmet au routeur. Il permet d'éviter que plusieurs pages PHP soient directement accessibles et de centraliser la gestion des requêtes.

**2. Pourquoi public/ est-il le seul dossier exposé par le serveur ?**

Parce qu'il doit contenir uniquement les fichiers accessibles au navigateur. Les autres dossiers contiennent des traitements internes, des configurations et des données qui doivent rester protégés.

**3. Que contient $_SERVER['REQUEST_URI'] et comment isole-t-on le chemin ?**

Cette variable contient l'URI demandée par le navigateur, avec éventuellement les paramètres de la chaîne de requête.

On utilise parse_url() avec PHP_URL_PATH pour récupérer uniquement le chemin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 signifie que la ressource demandée n'existe pas. 405 signifie que la ressource existe mais que la méthode HTTP utilisée n'est pas autorisée.

**5. Quel est le rôle de ob_start() et ob_get_clean() dans la fonction vue() ?**

ob_start() commence à capturer le contenu HTML généré par le template. ob_get_clean() récupère ce contenu sous forme de chaîne de caractères et arrête la capture. Le résultat est ensuite inséré dans layout.php grâce à la variable $contenu.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...).**

- Les fonctions sont globales, ce qui peut provoquer des conflits de noms lorsque l'application devient plus grande.
- Les requêtes SQL sont directement présentes dans les actions, ce qui mélange les traitements métier et l'accès aux données.

---

## 9. Bilan

**Une notion maintenant claire :**

Le fonctionnement du routeur et la manière dont une requête HTTP est associée à une fonction selon son chemin et sa méthode.

**Une notion encore floue :**

La gestion avancée des sessions PHP et l'organisation des requêtes SQL dans une architecture plus complexe.

**Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :**

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}
déclare une fonction que le routeur peut appeler pour traiter la route d’accueil.

**Part du travail assistée par l'IA (estimation en 40%)**

L'IA m'a aidé pour plusieurs fichiers et explications, mais j'ai également réalisé des configurations, des tests et des adaptations.

**Trois limites de mon code actuel (pour la séance 4) :**

1. Les requêtes SQL sont encore directement écrites dans les fonctions d'actions.
2. Les fonctions sont globales et ne sont pas encore organisées en classes.
3. La gestion des erreurs et des messages pourrait être améliorée pour rendre l'application plus robuste.

**Question à poser en début de séance 4 :**

Comment organiser les requêtes SQL et les traitements métier dans des fichiers séparés pour améliorer encore la structure de l'application ?

je peux placer les requêtes SQL dans des classes dédiées, par exemple EquipementRepository et PretRepository. Les règles métier — validation, durée maximale d’un prêt et disponibilité — vont dans des services ou modèles, comme PretService. Le contrôleur coordonne ces classes, puis transmet les données à la vue, qui se limite à l’affichage. Ainsi, chaque fichier a une responsabilité claire et la logique métier peut être testée sans lancer de requête HTTP

**Niveau perçu après la séance :**

| Compétence | 1 | 2 | 3 | 4 |
|---|:---:|:---:|:---:|:---:|
| Lire une requête HTTP (méthode, chemin) |  |  | ☒ |  |
| Écrire une expression régulière simple |  | ☒ |  |  |
| Organiser du code en plusieurs fichiers |  |  | ☒ |  |
| Utiliser les fonctions de mise en tampon (ob_start) |  | ☒ |  |  |
| Notions de sécurité d'un serveur web |  |  | ☒ |  |
