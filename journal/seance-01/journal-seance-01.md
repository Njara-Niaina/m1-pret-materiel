# Journal de la séance 1 : HTML, CSS et Bootstrap

| Information | Valeur |
|---|---|
| Numéro ETU | 003838 |
| Nom et prénom | RAZAFINDRAMANANA Njaraniaina |
| Date | 23/12/2026 |
| Durée réelle | 5h |
| Dépôt public | https://github.com/Njara-Niaina/m1-pret-materiel.git |
| Chemin de ce journal | `journal/seance-01/journal-seance-01.md` |
| Dernier commit | Rendu seance 1 |

> **À compléter honnêtement avant le rendu :** durée, URL et commit, auto-évaluations, essais navigateur, captures et observations personnelles. Le code et ce brouillon de journal ont été réalisés avec l'aide d'une IA. Le sujet demande de pouvoir expliquer chaque ligne sans IA.

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner). **À remplir par l'étudiant.**

| Compétence | 1 | 2 | 3 | 4 |
|---|---:|---:|---:|---:|
| Structure d'une page HTML | ☐ | ☐ | ☒  | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒  | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒  | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒  | ☐ | ☐ |
| Tests responsive | ☐ | ☒  | ☐ | ☐ |

## 2. Journal des étapes

Les heures et la durée exacte ne sont pas connues ici : les compléter d'après le travail réellement effectué.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| À noter | 1 | Pages HTML et liste d'équipements préparées à partir du sujet avec assistance IA. | Les pages doivent être comprises et validées, pas seulement reprises. | Relecture du code ; validation HTML et affichage navigateur encore à faire. |
| À noter | 2 | Formulaire avec labels, champs et validation native préparé avec assistance IA. | Vérifier les champs, le focus des labels et la validation dans le navigateur. | Vérification statique des associations label/champ ; essais navigateur à faire. |
| À noter | 3 | Classes Bootstrap et menu responsive intégrés avec assistance IA. | Expliquer chaque classe et confirmer le rendu responsive. | Consulter la documentation Bootstrap et tester les largeurs prévues. |
| À noter | 4 | Structure responsive prévue avec `navbar-expand-lg` et `table-responsive`. | Le rendu visuel réel à 360, 768 et 1280 px n'a pas été vérifié. | Capturer les trois largeurs après essai dans le navigateur. |
| À noter | 5 | Page détail VP-001 et liens vers liste/formulaire préparés avec assistance IA. | Vérifier le parcours complet dans le navigateur. | Tester chaque lien ; vérification navigateur encore à faire. |
| À noter | 6 | Journal adapté au modèle fourni. | Certains renseignements et constats personnels manquent. | Les laisser à compléter plutôt que les inventer. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

Réponse : `meta viewport` indique au navigateur mobile d'adapter la largeur de la page à celle de l'écran. `thead` contient les en-têtes du tableau et `tbody` ses lignes de données ; cette séparation clarifie la structure et aide les outils d'assistance à interpréter le tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

Réponse : `id` identifie un élément dans la page et permet notamment de relier un `<label for="...">` à son champ. `name` nomme la donnée envoyée avec le formulaire ; côté PHP, c'est ce nom qui sert à retrouver la valeur reçue.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

Réponse : avec `navbar-expand-lg`, la navigation est dépliée à partir du breakpoint `lg` de Bootstrap, soit 992 px par défaut ; en dessous, elle utilise le bouton de repli.

## 3. Journal IA

> Les échanges ci-dessous sont résumés fidèlement. La toute première durée d'essai seul n'a pas été consignée : ne pas prétendre avoir fait dix minutes si ce n'est pas le cas. La première demande sollicitait la réalisation des pages entières ; cela dépasse les usages décrits pour les parties guidées 1 et 2. Signalez-le à l'enseignant et demandez-lui comment traiter cette situation avant de présenter le code comme travail acquis.

### Échange n° 1

- **Partie / niveau :** Demande de réalisation des livrables de la séance ; génération d'un brouillon de pages complètes.
- **Essai seul avant le prompt (durée, résultat) :** Durée et résultat non consignés ; à déclarer honnêtement.
- **Prompt envoyé :** « réalise moi ceci dans ce projet », accompagné du sujet complet de la séance 1.
- **Réponse retenue (résumé) :** Brouillon des pages liste, formulaire, détail et accueil, avec Bootstrap, et contenu de journal.
- **Réponse rejetée ou modifiée, avec la raison :** Le rendu navigateur et les validations n'ont pas été attestés ; les présenter comme effectués aurait été inexact. Certains détails ajoutés au formulaire (par exemple `autocomplete` et l'option de sélection initiale) ne figuraient pas mot pour mot dans le sujet.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** Vérification statique des liens locaux, identifiants uniques, labels et champs requis. Pas de test navigateur ni de validateur HTML réalisé.
- **Apprentissage (une phrase, avec vos mots) :** À reformuler personnellement après avoir expliqué le code sans IA.

### Échange n° 2

- **Partie / niveau :** Vérification de conformité au sujet.
- **Essai seul avant le prompt :** Sans objet / non consigné.
- **Prompt envoyé :** Demande de confirmer que le travail ne contient rien en dehors du sujet.
- **Réponse retenue :** Le contenu reste dans le sujet, mais quelques détails de formulaire et de mise en page sont des ajouts ; leur présence a été signalée.
- **Réponse rejetée ou modifiée :** Aucune modification du code à la suite de cet échange.
- **Vérification effectuée :** Lecture de `formulaire.html` et comparaison avec les exigences du sujet ; pas de test visuel.
- **Apprentissage :** Distinguer une exigence explicitement demandée d'un choix d'implémentation supplémentaire et savoir expliquer ce choix.

### Échange n° 3

- **Partie / niveau :** Mise en forme du journal.
- **Essai seul avant le prompt :** À renseigner honnêtement.
- **Prompt envoyé :** Demande de reprendre le modèle fourni, avec le numéro ETU et le nom de l'étudiant.
- **Réponse retenue :** Adaptation du modèle et remplissage des informations connues et des réponses factuelles ; les résultats de tests et avis personnels inconnus restent à compléter.
- **Réponse rejetée ou modifiée :** Les auto-évaluations, durées et expériences personnelles n'ont pas été inventées.
- **Vérification effectuée :** Comparaison des rubriques avec le modèle fourni.
- **Apprentissage :** Un journal doit rapporter les actions et vérifications réellement effectuées ; ne pas présenter une réponse préparée par IA comme une réflexion personnelle.

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucun incident de page n'a été rapporté ; la validation HTML et les essais navigateur restent à faire. | Non déterminé. | Compléter après les tests réels. | Tester chaque page et consigner le résultat au moment de l'essai. |

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi (A, B, C ou D) :** Aucun défi déclaré comme réalisé.
- **Démarche suivie :** Sans objet.
- **Résultat (captures dans `journal/seance-01/captures/`) :** Aucune capture produite pour l'instant.
- **Limites constatées :** Le défi n'a pas été testé.

Pour le défi C (Tailwind), complétez la comparaison uniquement si ce défi a été réalisé :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | À mesurer | À mesurer |
| Lisibilité du HTML | À évaluer | À évaluer |
| Rapidité pour obtenir un premier résultat | À évaluer | À évaluer |
| Liberté de personnalisation | À évaluer | À évaluer |

## 6. Auto-évaluation finale (sans IA, de mémoire)

**À faire sans consulter les réponses ci-dessus ni demander à l'IA.** Cette section est laissée vide pour ne pas fabriquer une auto-évaluation personnelle.

1. Quatre balises sémantiques de structure et leur rôle :  
   Réponse personnelle :- <header> : définit l'en-tête d'une page ou d'une section.
- <nav> : contient les liens de navigation.
- <main> : contient le contenu principal de la page.
- <footer> : définit le pied de page avec des informations complémentaires. ______________________________________________

2. Pourquoi associer `label` et champ avec `for` et `id` ?  
   Réponse personnelle :Pour associer le texte du label à son champ de formulaire. Cela permet notamment de cliquer sur le label pour sélectionner le champ et facilite l'utilisation du formulaire. ______________________________________________

3. Effet de `col-md-6` à 500 px, puis à 900 px :  
   Réponse personnelle : À 500 px, la classe col-md-6 ne s'applique pas encore, donc la colonne occupe toute la largeur disponible. À 900 px, elle occupe la moitié de la largeur, soit 50 %.______________________________________________

4. Différence entre `container` et `container-fluid` :  
   Réponse personnelle :container possède une largeur maximale qui varie selon la taille de l'écran, tandis que container-fluid occupe toujours 100 % de la largeur disponible. ______________________________________________

5. Priorité entre `style.css` et Bootstrap pour une même propriété :  
   Réponse personnelle :Si les deux fichiers définissent la même propriété CSS, la règle qui a la priorité dépend de la spécificité, de l'ordre de chargement et de l'utilisation éventuelle de !important. À spécificité égale, la dernière règle chargée est prioritaire. ______________________________________________

6. Intérêt et coût d'un framework CSS :  
   Réponse personnelle : Un framework CSS comme Bootstrap permet de créer rapidement des interfaces web responsives et d'avoir un design cohérent. Cependant, il peut ajouter du poids au projet et limiter la personnalisation si on ne maîtrise pas bien ses classes.______________________________________________

## 7. Bilan

- **Une notion maintenant claire :** La différence entre `id`, qui identifie le champ dans la page et le relie au `label`, et `name`, qui nomme la donnée envoyée au serveur.
- **Une notion encore floue :** La priorité entre les règles Bootstrap et celles de `style.css`, notamment quand leur spécificité diffère.
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :** `seance-01/formulaire.html`, ligne 55 : `class="col-md-6 mb-3"` (à revoir : le breakpoint `md` et les classes d'espacement).
- **Part du travail assistée par l'IA (estimation en %) :** Environ 40 % 

### Niveau perçu après la séance

À remplir personnellement après les exercices, sans IA.

| Compétence | 1 | 2 | 3 | 4 |
|---|---:|---:|---:|---:|
| Structure d'une page HTML | ☐ | ☐ | ☒  | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒  | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒  | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒  | ☐ |
| Tests responsive | ☐ | ☐ | ☒  | ☐ |






