Journal de la séance 3 : point d'entrée unique et routage




Numéro ETU
À renseigner

Nom et prénom
Njara Niaina

Date
30 décembre 2026

Durée réelle
Vérification et finalisation réalisées

Dépôt public


Chemin de ce journal
journal/seance-03/journal-seance-03.md
Dernier commit


Système et version de PHP




1. Avant de commencer (3 min)
Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).
Compétence
1
2
3
4
Lire une requête HTTP (méthode, chemin)
☐
☐
☐
☐
Écrire une expression régulière simple
☐
☐
☐
☐
Organiser du code en plusieurs fichiers
☐
☐
☐
☐
Utiliser les fonctions de mise en tampon (ob_start)
☐
☐
☐
☐
Notions de sécurité d'un serveur web
☐
☐
☐
☐

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

2. Journal des étapes
Heure
Partie
Actions réalisées
Difficulté rencontrée
Solution trouvée


1








2








3








4








5








6







Questions posées par le TP
Partie 1 : quelle différence de comportement entre /equipements et /equipements/ avant et après rtrim ? Pourquoi public/ est-il passé en racine du serveur plutôt que seance-03/ ?
Réponse :
Avant rtrim(), /equipements et /equipements/ étaient deux chemins distincts ; après rtrim(), les deux chemins sont normalisés en /equipements. public/ est la racine exposée pour empêcher l'accès direct aux fichiers src/, templates/, data/ et configuration.
Partie 2 : que signifie l'opérateur ... dans $action(...) ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?
Réponse :
L'opérateur ... transmet les captures du routeur comme arguments séparés à la fonction. 404 signifie que le chemin ou la ressource n'existe pas ; 405 signifie que l'adresse existe mais pas pour la méthode demandée. La conversion en entiers évite les identifiants invalides et garantit un paramètre cohérent pour les requêtes préparées.
Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?
Réponse :
Dans le navigateur, seul public/index.php doit être accessible directement ; les fichiers src/, templates/ et data/ sont hors de la racine publique. Chaque ancienne page répétait la connexion, les requêtes, le HTML, la mise en page et les contrôles ; chaque responsabilité est maintenant écrite une fois dans les actions, helpers, routeur et gabarits.
Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?
Réponse :
Les configurations sensibles, mots de passe et bases de données doivent rester hors de public/. Même avec un serveur PHP, tout fichier placé dans public/ peut être téléchargé si le serveur lui donne une URL.

3. Tests du routeur (partie 4)
Test
Résultat observé
Conforme à l'attendu ?
GET /
200

GET /equipements/
200

GET /equipements/3?q=x
200

GET /equipements/999
404

GET /equipements/abc
404

POST /equipements
405

GET /prets/3/retour
405

POST /prets/3/retour (prêt déjà rendu)
404 après réinitialisation ; 302 lors d'un prêt actif

GET /index.php
404



4. Expérience de la partie 5 : exposer la base
Adresse testée et code obtenu pour /pret.sqlite avec la base dans public/ :
GET /pret.sqlite : 200. Le fichier SQLite était téléchargeable directement.
Codes obtenus pour /src/db.php, /templates/layout.php, /data/pret.sqlite avec la base remise dans data/ :
404 pour /src/db.php, /templates/layout.php et /data/pret.sqlite.
Explication du risque :
Tout fichier placé dans public/ peut être demandé directement, copié ou téléchargé. Une base de données contenant des emprunteurs, e-mails ou données internes ne doit donc jamais s'y trouver.
Règle d'architecture retenue :
Exposer uniquement public/ ; conserver code source, gabarits, configuration et données dans des dossiers hors de la racine du serveur.

5. Journal IA
Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.
Échange n° 1
Partie / niveau :
Partie 2 à 3 / niveau 2
Essai seul avant le prompt (durée, résultat) :
Essai et inspection du code existant : plusieurs fichiers étaient encore provisoires ou contenaient l'ancien accès direct.
Prompt envoyé :
« Vérifie que tous les livrables de la séance 3 sont faits et complète ceux qui manquent. »
Réponse retenue (résumé) :
Migration du routeur, des actions, des gabarits, des redirections anciennes adresses et finalisation du journal.
Réponse rejetée ou modifiée, avec la raison :
Les gabarits n'ont conservé aucun accès à $_GET, $_POST ou à la base ; toute cette logique a été déplacée dans les actions.
Vérification effectuée (documentation, test, relecture du code) :
php -l sur tous les fichiers PHP, php init.php, démarrage PHP intégré et tests curl des routes.
Apprentissage (une phrase, avec vos mots) :
Un seul point d'entrée simplifie les adresses et centralise le choix de la réponse HTTP.
Échange n° 2
Partie / niveau :
Essai seul avant le prompt (durée, résultat) :
Prompt envoyé :
Réponse retenue (résumé) :
Réponse rejetée ou modifiée, avec la raison :
Vérification effectuée (documentation, test, relecture du code) :
Apprentissage (une phrase, avec vos mots) :
(Dupliquez le bloc autant de fois que nécessaire.)

6. Erreurs et corrections
Message d'erreur copié exactement, avec le fichier et la ligne indiqués.
Message d'erreur exact
Cause trouvée
Correction
Comment l'éviter










7. Défi de niveau 3 (si réalisé)
Défi choisi (A, B, C ou D) :
D. Redirection des anciennes adresses
Démarche suivie :
Ajout de deux routes GET pour liste.php et detail.php. L'ancienne liste redirige vers /equipements ; detail.php valide l'identifiant reçu en GET et redirige vers /equipements/{id}, sinon vers /equipements.
Résultat (captures dans journal/seance-03/captures/) :
Tests curl : liste.php et detail.php?id=3 ont répondu avec 301.
Limites constatées :
Le défi gère les anciennes adresses demandées ; il ne couvre pas les autres anciennes variantes.

8. Auto-évaluation finale (sans IA, de mémoire)
1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout
Le point d'entrée unique est public/index.php : le serveur lui transmet toutes les requêtes, puis le routeur choisit une action. Cela évite des fichiers PHP répétés pour chaque page et centralise les connexions, liens et erreurs.
2. Pourquoi public/ est-il le seul dossier exposé par le serveur ?
Pour que src/, templates/, config.php et data/ ne soient jamais accessibles directement par URL.
3. Que contient $_SERVER['REQUEST_URI'] et comment isole-t-on le chemin ?
Il contient l'URI de la requête, paramètres inclus. parse_url(..., PHP_URL_PATH) puis rtrim() isolent et normalisent le chemin.
4. Quelle différence entre une erreur 404 et une erreur 405 ?
404 : ressource ou chemin introuvable ; 405 : chemin connu mais méthode HTTP non autorisée.
5. Quel est le rôle de ob_start() et ob_get_clean() dans la fonction vue() ?
ob_start() commence la capture du gabarit, puis ob_get_clean() récupère son HTML et arrête la capture pour l'insérer dans la mise en page.
6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)
Les fonctions restent globales et les requêtes SQL sont encore présentes au milieu des actions ; une organisation orientée objet ou des services viendrait séparer ces responsabilités.

9. Bilan
Une notion maintenant claire :
Une notion encore floue :
Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :
Part du travail assistée par l'IA (estimation en %) :
Trois limites de mon code actuel (pour la séance 4) : 1. 2. 3.
1. Fonctions PHP globales. 2. SQL au milieu des actions. 3. Validation et affichage encore fortement associés.
Question à poser en début de séance 4 :
Niveau perçu après la séance
Compétence
1
2
3
4
Lire une requête HTTP (méthode, chemin)
☐
☐
☐
☐
Écrire une expression régulière simple
☐
☐
☐
☐
Organiser du code en plusieurs fichiers
☐
☐
☐
☐
Utiliser les fonctions de mise en tampon (ob_start)
☐
☐
☐
☐
Notions de sécurité d'un serveur web
☐
☐
☐
☐


10. Liste de contrôle avant rendu
php init.php recrée la base et php -S localhost:8000 -t public démarre l'application
[x]
Aucun fichier PHP hors de public/index.php n'est accessible directement
[x]
Numéro ETU renseigné en tête de journal
[À renseigner]
Journal placé dans journal/seance-03/ du dépôt public
[x]
Captures dans journal/seance-03/captures/
[À fournir avec les captures réelles]
Sources placées dans seance-03/, commits poussés
[x] sources ; [ ] commit/push/tag à effectuer
Tag seance-03 créé et poussé
[ ] à effectuer après le commit et le push
