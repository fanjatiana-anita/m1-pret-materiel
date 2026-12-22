# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003255|
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita|
| **Date** | 21/12/2026 |
| **Durée réelle** | environ 3 h 15 (22:28 → 01:15, pause, puis 03:40 → 04:10) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Journal et captures de la séance 1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | [x] | ☐ |
| Formulaire HTML | ☐ | ☐ | [x] | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | [x] | ☐ | ☐ |
| Grille Bootstrap | ☐ | [x] | ☐ | ☐ |
| Tests responsive | ☐ | [x] | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:30 | 1 | Remplissage des trous de liste.html, ajout de 3 équipements, validation HTML | Validateur W3C en panne (503), balises sémantiques inconnues, 4e ligne en dehors du tbody | Validation en local avec vnu-jar, utilisation de header, nav et main, ligne remise dans le tbody |
| 00:05 | 2 | Formulaire de prêt dans formulaire.html avec le même en-tête et pied de page, trous complétés, validation HTML | E-mail mis en type text, donc pas vérifié ; liste des équipements incomplète | Passage en type email, ajout des 4 équipements dans le select |
| 00:24 | 3 | Ajout des liens Bootstrap, puis des classes du cahier des charges sur liste.html et formulaire.html (navbar, container, tableau, pastilles, boutons, formulaire, pied de page) | Je ne savais pas quelles classes utiliser pour chaque point | Liste des classes par point, puis application sur les deux pages et validation HTML. Pas de CSS personnalisé, Bootstrap a suffi |
| 00:45 | 4 | Test de liste.html et formulaire.html à 360, 768 et 1280 px dans les outils de développement, 6 captures dans captures/ | À 360 px le tableau est plus large que l'écran | Le tableau est dans un table-responsive : il défile dans son cadre et la page ne déborde plus |
| 03:40 | 5 | Page detail.html d'après la maquette : même navigation et pied de page, lien de retour, fiche de l'équipement, bouton Emprunter vers le formulaire, historique des prêts | Erreur du validateur : un ul ne peut pas être dans un span ; mise en forme de la fiche | Titre h3 + liste à la place du span ; composants Card et List group de Bootstrap |
| 04:08 | 6 | Défi D : audit Lighthouse de liste, formulaire et détail, puis correction de deux problèmes | Lighthouse refusait la page ouverte en file:// ; accessibilité déjà à 100, donc rien à corriger dans cette catégorie | Serveur local avec python3 -m http.server ; correction de deux problèmes signalés ailleurs : meta description manquante et index.html vide |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Le meta viewport sert à adapter la page à la taille de l'écran, surtout sur téléphone. Sans lui, la page s'affiche en tout petit comme sur un ordinateur.
> On sépare thead et tbody pour bien distinguer les titres des colonnes et les données du tableau. C'est plus clair à lire et plus facile à mettre en forme.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : L'id sert dans la page, par exemple pour relier un label à son champ. Le name est le nom avec lequel la valeur est envoyée quand on valide le formulaire. C'est le name que PHP utilisera.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Le menu se replie en dessous de 768 px. À 768 px les liens s'affichent, en dessous il y a le bouton menu. C'est la classe navbar-expand-md qui décide de ce seuil (md = 768 px).

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 min, page écrite seule, mais le validateur affichait une erreur 503
- **Prompt envoyé** : « Pourquoi validator.w3.org me donne une erreur 503 ? »
- **Réponse retenue** (résumé) : le serveur du W3C était en panne, on peut valider en local avec vnu-jar.
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : validation locale avec vnu-jar
- **Apprentissage** (une phrase, avec vos mots) : une erreur 5xx vient du serveur, pas de mon code.

### Échange n° 2

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** : j'avais utilisé des div et un span
- **Prompt envoyé** : « À quoi servent les balises d'en-tête, de navigation et de contenu principal ? »
- **Réponse retenue** : rôle de header, nav, main et footer
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : balises placées dans liste.html puis nouvelle validation
- **Apprentissage** : ces balises indiquent le rôle de chaque zone de la page, contrairement à div.

### Échange n° 3

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** : 4e équipement ajouté seule
- **Prompt envoyé** : « Relis ma page liste.html et aide-moi pour le journal. »
- **Réponse retenue** : la 4e ligne était en dehors du tbody, elle a été remise dedans. Aide pour la mise en forme du journal.
- **Réponse rejetée ou modifiée** : réponses du journal raccourcies
- **Vérification effectuée** : nouvelle validation, aucune erreur
- **Apprentissage** : vérifier où se ferme chaque balise avant d'ajouter une ligne.

### Échange n° 4

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt** : formulaire écrit seule
- **Prompt envoyé** : « Est-ce que mon formulaire est correct ? »
- **Réponse retenue** : l'e-mail doit être en type email pour être vérifié, et il manquait des équipements dans la liste.
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : validation HTML, aucune erreur
- **Apprentissage** : le type du champ décide de ce que le navigateur vérifie.

### Échange n° 5

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt** : liens Bootstrap ajoutés seule dans les deux pages
- **Prompt envoyé** : « Verifier la partie 3 dans les pages. »
- **Réponse retenue** : les classes Bootstrap des 7 points devaient etre ajoutées.
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : validation HTML, test dans le navigateur
- **Apprentissage** : navbar-expand-md replie le menu sous 768 px, et col-md-6 met deux champs côte à côte à partir de cette largeur.

### Échange n° 6

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt** : captures faites seule aux 3 largeurs
- **Prompt envoyé** : « Comment corriger le débordement du tableau sur mobile ? »
- **Réponse retenue** : le table-responsive déjà en place suffit, le tableau défile dans son cadre sans faire déborder la page
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : test à 360 px dans les outils de développement
- **Apprentissage** : table-responsive ajoute un défilement horizontal au tableau seulement.

### Échange n° 7

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt** : première version de detail.html faite seule, avec une erreur de validation
- **Prompt envoyé** : « Je ne sais pas comment faire la mise en forme de detail.html. »
- **Réponse retenue** : pistes (card, badge, list group, lien stylé en bouton), puis page corrigée
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : validation HTML, liens Voir et Emprunter testés
- **Apprentissage** : un span ne contient que du texte en ligne, pas de bloc comme ul.

### Échange n° 8

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt** : audits Lighthouse lancés seule sur les trois pages
- **Prompt envoyé** : « Lighthouse dit "Can only audit pages on HTTP or HTTPS". » puis « comment corriger les pages. »
- **Réponse retenue** : lancer un serveur local ; ajout des meta descriptions et remplissage de index.html
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : validation HTML des 4 pages, nouvel audit Lighthouse
- **Apprentissage** : Lighthouse ne marche qu'avec une adresse http, et un bon score d'accessibilité vient surtout des balises sémantiques et des labels.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| « 503 Service Unavailable » sur validator.w3.org | Le serveur du W3C était en panne | Validation en local avec `npx vnu-jar seance-01/liste.html` | Garder une solution de secours hors ligne |
| Page valide mais non sémantique | J'avais rempli les trous avec div et span | Remplacement par header, nav, main | Relire les objectifs du TP, pas seulement le validateur |
| 4e ligne en dehors du tableau de données | Ligne ajoutée après `</tbody>` | Ligne déplacée dans le tbody | Regarder où se ferme chaque balise |
| Un e-mail sans @ était accepté | Champ e-mail en type text | Type email | Choisir le bon type pour chaque champ |
| Element “ul” not allowed as child of element “span” | Liste placée dans un span | Titre h3 puis ul, sans span | Réserver span au texte dans une ligne |
| Lighthouse : « Can only audit pages on HTTP or HTTPS » | Page ouverte directement depuis le disque (file://) | Serveur local : python3 -m http.server 8000 | Tester les pages avec un serveur local |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, accessibilité (audit Lighthouse)
- **Démarche suivie** : audit Lighthouse sur les trois pages servies en local. Avant : Performance 98-99, Accessibility 100, Best Practices 100, SEO 90 sur les trois pages. Problème 1 : « Document does not have a meta description », corrigé par une meta description dans chaque page. Problème 2 : la navigation menait vers index.html qui était vide, page remplie avec le même squelette que les autres. Après : SEO 100 sur les trois pages, les autres scores ne changent pas
- **Résultat** (captures dans `journal/seance-01/captures/`) : lighthouse-avant.png, lighthouse-apres.png
- **Limites constatées** : les alertes de performance (render-blocking requests, unused CSS) viennent de Bootstrap chargé en entier depuis le CDN. On ne peut pas les corriger sans changer la façon de charger Bootstrap.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale ( de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : le haut de la page, avec le titre et le menu.  
> nav : le menu avec les liens.  
> main : le contenu principal de la page.  
> footer : le bas de la page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour relier le texte au champ. Quand on clique sur le texte, on arrive dans le champ, et c'est mieux pour l'accessibilité.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, le champ prend toute la largeur. À 900 px, il prend la moitié, donc deux champs peuvent être côte à côte.

**4. Différence entre `container` et `container-fluid`**

> container est centré avec des marges sur les côtés, container-fluid prend toute la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est style.css qui gagne, parce qu'il est chargé après Bootstrap, sauf si la règle de Bootstrap est plus précise.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : on va plus vite, la page est jolie et s'adapte aux écrans sans écrire de CSS.  
> Coût : il y a beaucoup de classes dans le HTML, il faut les apprendre, et le fichier est lourd.

---

## 7. Bilan

- **Une notion maintenant claire** : les tailles de Bootstrap. md veut dire à partir de 768 px, c'est pour ça que le menu se replie et que les dates passent l'une sous l'autre en dessous.
- **Une notion encore floue** : quelle règle CSS gagne quand il y en a plusieurs, je n'ai pas encore essayé car je n'ai rien écrit dans style.css.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-01/liste.html, ligne 16, le bouton du menu sur mobile (data-bs-target, aria-controls, aria-expanded).
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Question à poser en début de séance 2** : comment PHP récupère ce qu'on a écrit dans le formulaire, et quelle est la différence entre get et post ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | [x] |
| Formulaire HTML | ☐ | ☐ | [x] | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | [x] | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | [x] | ☐ |
| Tests responsive | ☐ | ☐ | [x] | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
