# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita |
| **Date** | 23/12/2026  |
| **Durée réelle** | environ 2 h 30 (09:07 → 11:35) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `2ce7a2c` Séance 3, partie 6 : défi A, routes à paramètres nommés |
| **Système et version de PHP** | Linux Ubuntu 24.04 et PHP 8.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | [x] | ☐ |
| Écrire une expression régulière simple | ☐ | [x] | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | [x] | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | [x] | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | [x] | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le tableau $pastille est copié dans liste.php et detail.php.
2. Chaque page fait ses propres requêtes SQL au milieu du HTML, il n'y a pas d'endroit unique pour lire les équipements et les prêts.
3. Les états « Disponible », « Prêté » et « En panne » sont écrits à la main à plusieurs endroits (schema.sql, formulaire.php, detail.php, liste.php).

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:07 | 1 | public/index.php affiche la requête pour /, /equipements, /equipements/3?q=cam et /n-importe-quoi : l'URI, le chemin et la requête changent, la méthode (GET) reste la même et c'est toujours index.php qui répond. chemin_courant() complété dans src/helpers.php (parse_url, rtrim). src/config.php avec RACINE, DB_FILE et NOM_APPLICATION, src/db.php avec une seule connexion par requête, e() déplacée dans helpers.php, init.php mis à jour | config.php écrit sans <?php ni constantes ;    init.php chargeait encore inc/db.php | Correction : 3 constantes avec const, variable static $pdo dans connecter(), init.php charge src/config.php et src/db.php |
| 09:35 | 2 | Motifs de src/routes.php (\d+), trous de src/router.php (preg_match, intval, 405, 404), fonction erreur() dans helpers.php, actions provisoires dans actions.php, public/index.php qui charge src/ et appelle repartir() ; 11 adresses testées | Je ne connaissais pas la syntaxe des expressions régulières et des fonctions à mettre ; erreur de syntaxe dans helpers.php (erreur() sans corps) | Explication de chaque trou, puis trous remplis seule ; corps de erreur(), actions manquantes et require de index.php ajoutés |
| 09:55 | 3 | Migration des pages de la séance 2 : helpers.php (classe_etat, url, vue, rediriger, erreur avec gabarit), actions.php avec les 6 vraies actions, gabarits sans accès à la base, layout.php commun, bouton « Enregistrer le retour » en POST, constante ETATS dans config.php ; suppression de inc/ et retour.php, CSS déplacé dans public/css | J'avais écrit des fonctions avec des erreurs dans helpers.php (dont rediger au lieu de rediriger), les actions étaient encore provisoires et les gabarits étaient les anciennes pages complètes | Migration faite  puis testée route par route : 200, 404 et 405 comme prévu, prêt et retour qui changent l'état, validation HTML sans erreur |
| 10:42 | 4 | Tests des 9 requêtes du TP avec curl -i, plus POST /prets/1/retour et /prets/99/retour | Un prêt déjà rendu donnait 404, comme un prêt qui n'existe pas | action_retour sépare les deux cas : 404 si le prêt n'existe pas, 409 si déjà rendu |
| 10:50 | 5 | Expérience : base déplacée dans public/ et DB_FILE adapté, téléchargement de /pret.sqlite, puis base remise dans data/ et tests de /src/db.php, /templates/layout.php, /data/pret.sqlite | Je ne savais pas la source de certaines erreurs  | Expérience faite  en suivant les 4 étapes du TP, puis tout remis comme avant (git status vide) |
| 11:05 | 6 | Défi A : routes écrites sous la forme /equipements/{id} dans routes.php, fonction motif() dans router.php qui construit la regex, repartir() qui utilise motif($route) ; tests de la partie 4 refaits | Je ne savais pas comment transformer {id} en expression régulière | Guidage étape par étape : preg_replace remplace chaque {nom} par (\d+), puis ajout de #^ et $# autour ; mêmes codes qu'en partie 4 |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans rtrim, /equipements et /equipements/ sont deux chemins différents : le routeur ne reconnaîtrait que le premier. Avec rtrim, la barre de fin est enlevée et les deux donnent /equipements. Le chemin / reste /, sinon il deviendrait vide.
>
> Avec -t public, le navigateur ne peut ouvrir que ce qui est dans public/. Les dossiers src/ et data/ et le fichier schema.sql ne sont plus accessibles par une adresse : /data/pret.sqlite est maintenant traité par index.php au lieu de télécharger la base.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` déplie le tableau : chaque case devient un argument séparé. Avec $trouve = [3], `$action(...$trouve)` revient à écrire `action_detail(3)`.
>
> 404 veut dire que l'adresse n'existe pas (/equipements/abc). 405 veut dire que l'adresse existe mais pas avec cette méthode (POST sur /equipements, GET sur /prets/2/retour). On sait ainsi ce qu'il faut corriger : l'adresse ou la méthode.
>
> La conversion en entier est faite une seule fois dans le routeur, pour toutes les routes. Chaque action reçoit directement un int et n'a plus besoin de refaire (int) comme dans la séance 2.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier PHP est accessible depuis le navigateur : public/index.php. Tous les autres (src/, templates/, init.php) sont en dehors de public/.
>
> Chaque ancienne page contenait le require de la base et la connexion, l'en-tête, la navigation et le pied de page, le tableau $pastille des couleurs et des adresses en .php. Maintenant c'est écrit une seule fois : config.php (constantes et états), db.php (connexion), layout.php (mise en page), classe_etat() pour la pastille et url() pour les adresses.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Tout ce qui est secret ou sensible (configuration, mots de passe, base de données, code PHP de src/) reste en dehors du dossier public. Seul public/ est servi par le serveur, et il ne contient que index.php et les fichiers que le navigateur doit charger (CSS, images). Avec la base dans public/, n'importe qui pouvait la télécharger avec une simple adresse.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil (route action_accueil) | Oui, 200 attendu |
| `GET /equipements/` | 200, liste des équipements : rtrim enlève la barre finale | Oui, 200 attendu |
| `GET /equipements/3?q=x` | 200, fiche du Raspberry Pi 4 : parse_url ignore ?q=x | Oui, 200 attendu |
| `GET /equipements/999` | 404, « Équipement introuvable » : la route correspond, mais l'équipement n'existe pas (action_detail) | Oui, 404 attendu |
| `GET /equipements/abc` | 404, « Page introuvable » : \d+ refuse abc, aucune route ne correspond (routeur) | Oui, 404 attendu |
| `POST /equipements` | 405 : le chemin existe seulement en GET | Oui, 405 attendu |
| `GET /prets/3/retour` | 405 : le chemin existe seulement en POST | Oui, 405 attendu |
| `POST /prets/3/retour` (prêt déjà rendu) | Le prêt 3 est en cours au départ : 1er POST 302 vers /equipements/2. 2e POST : 404 avant correction, 409 « Ce prêt a déjà été rendu » après. POST /prets/1/retour : 409. POST /prets/99/retour : 404 | Oui après correction : 409 attendu, le prêt existe mais son état empêche l'action |
| `GET /index.php` | 404 : aucune route /index.php, le routeur ne connaît que des adresses sans .php | Oui, 404 attendu |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite`, code 200 : le navigateur télécharge le fichier entier (20 480 octets, il commence par « SQLite format 3 »). En l'ouvrant, on lit tous les prêts avec les noms et les e-mails (Rakoto, Rasoa, Hery). L'application continuait à marcher normalement (/equipements en 200).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois (et aussi pour /pret.sqlite et /schema.sql). Ces fichiers ne sont pas dans public/, donc le serveur passe la main à index.php, et le routeur répond « Page introuvable ».
- **Explication du risque** : le serveur envoie tel quel tout fichier qui existe dans le dossier racine. Si la base est dedans, n'importe qui peut la télécharger sans passer par l'application : toutes les données, avec les e-mails des emprunteurs. Rien ne prévient, le site a l'air de marcher normalement.
- **Règle d'architecture retenue** : Tout ce qui est secret ou sensible (configuration, mots de passe, base de données, code PHP de src/) reste en dehors du dossier public. Seul public/ est servi par le serveur, et il ne contient que index.php et les fichiers que le navigateur doit charger (CSS, images).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : code du 1.1 mis dans public/index.php, trous de helpers.php pas encore remplis
- **Prompt envoyé** : « Je suis sur cette partie de helpers, apprends-moi ce qui doit être rempli »
- **Réponse retenue (résumé)** : explication des deux trous (parse_url garde seulement le chemin, rtrim enlève la barre de fin) et liste des étapes de la partie 1
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : trous remplis seule avec parse_url et rtrim
- **Apprentissage (une phrase, avec vos mots)** : parse_url découpe une adresse et PHP_URL_PATH garde seulement le chemin, sans ce qui suit le ?.



### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : lecture du TP, mais je ne connaissais pas la syntaxe des trous
- **Prompt envoyé (résumé)** : « Je dois remplir ces trous dans router.php, mais j'ignore la syntaxe »
- **Réponse retenue (résumé)** : explication des expressions régulières (# délimiteurs, ^ début, $ fin, ( ) capture, \d+ un ou plusieurs chiffres), de preg_match, de array_map avec intval, des codes 404 et 405, et de la fonction erreur() qui doit finir par exit ; puis valeur de chaque trou
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : trous remplis seule dans routes.php et router.php
- **Apprentissage (une phrase, avec vos mots)** : preg_match renvoie 1 si le chemin correspond au motif et met les parties entre parenthèses dans $trouve.

### Échange n° 3

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : trous justes ; erreur() commencée sans corps (erreur de syntaxe), 2 actions sur 6, index.php sans les require
- **Prompt envoyé (résumé)** : « Verifier ce qui ne va pas dans router.php ? »
- **Réponse retenue (résumé)** : corps de erreur() (http_response_code, echo e(), exit), 4 actions ajoutées, require des fichiers de src/ dans public/index.php
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : php -l sur tous les fichiers, 11 requêtes testées avec curl (200, 404 et 405 comme prévu)
- **Apprentissage (une phrase, avec vos mots)** : sans exit dans erreur(), le routeur afficherait le 405 puis aussi le 404.

### Échange n° 4

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : fonctions vides dans helpers.php (classe_etat, url, vue, rediger), actions provisoires, gabarits encore identiques aux pages de la séance 2
- **Prompt envoyé (résumé)** : « J'ai fait la partie 3, des corrections sont elles necesssaires ? »
- **Réponse retenue (résumé)** : helpers (vue avec extract, ob_start et ob_get_clean ; rediriger ; erreur qui affiche le gabarit d'erreur ; lien_actif), 6 actions avec la logique de la séance 2 et l'action de retour, layout.php et gabarits d'affichage seulement, constante ETATS, suppression de inc/ et retour.php, CSS dans public/css
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : php -l sur tous les fichiers ; recherche de connecter(), $_GET, $_POST et .php dans templates/ (aucun résultat) ; toutes les routes testées (liste, recherche, fiche, 404, formulaire, erreurs, prêt valide, retour, retour déjà fait, GET sur le retour) ; validation HTML sans erreur
- **Apprentissage (une phrase, avec vos mots)** : vue() exécute le gabarit dans un tampon avec ob_start, récupère le HTML avec ob_get_clean et le place dans layout.php à la place de $contenu.

### Échange n° 5

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : lecture du tableau de tests du TP
- **Prompt envoyé (résumé)** : « Comment le Corriger en 409 »
- **Réponse retenue (résumé)** : correction de action_retour  pour renvoyer 409 quand le prêt est déjà rendu
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : php -l, les 9 requêtes refaites après correction, plus /prets/1/retour (409) et /prets/99/retour (404), base recréée avec php init.php
- **Apprentissage (une phrase, avec vos mots)** : 404 veut dire que la ressource n'existe pas, 409 qu'elle existe mais que son état empêche l'action demandée.

### Échange n° 6

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : lecture des étapes, sans savoir par où commencer
- **Prompt envoyé (résumé)** : « J'ai essayé de faire la partie 5 mais des erreurs apparaissent»
- **Réponse retenue (résumé)** : téléchargement de /pret.sqlite (200, base lisible), puis base remise dans data/, DB_FILE rétabli et 404 pour /src/db.php, /templates/layout.php et /data/pret.sqlite
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : contenu du fichier téléchargé lu (prêts et e-mails), codes notés avec curl, git status vide à la fin (rien n'a changé dans le code)
- **Apprentissage (une phrase, avec vos mots)** : le serveur donne tout ce qui est dans public/, donc rien de secret ne doit y être.

### Échange n° 7

- **Partie / niveau** : Partie 6, défi A / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : lecture du défi, sans savoir comment construire la regex à partir de {id}
- **Prompt envoyé (résumé)** : « Guide-moi étape par étape pour reussir le défi A », puis « Est-ce correct ce que j'ai fait ? »
- **Réponse retenue (résumé)** : 4 étapes (réécrire routes.php, écrire motif() avec preg_replace, l'utiliser dans repartir(), refaire les tests de la partie 4), avec l'explication de la regex `#\{[a-z_]+\}#`
- **Réponse rejetée ou modifiée, avec la raison** : preg_quote proposé au début mais pas utilisé, car il transforme aussi les accolades et complique le remplacement ; nos routes n'ont pas de caractère spécial
- **Vérification effectuée (documentation, test, relecture du code)** : code écrit moi-même en suivant les étapes, test de motif() en ligne de commande, 4 requêtes curl (200, 404, 405, 409)
- **Apprentissage (une phrase, avec vos mots)** : le routeur peut fabriquer lui-même les expressions régulières à partir d'adresses lisibles, ce qui évite de les écrire à la main pour chaque route.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `src/config.php` ne contenait que `__DIR__ . '/..'` | Ni `<?php` ni `const` : PHP l'aurait affiché comme du texte | `<?php` puis `const RACINE`, `const DB_FILE`, `const NOM_APPLICATION` | Commencer chaque fichier PHP par `<?php` et nommer chaque valeur avec const |
| init.php chargeait encore `inc/db.php` | Fichier copié de la séance 2 sans mise à jour | `require` de `src/config.php` puis `src/db.php` | Chercher les anciens chemins (inc/) après un déplacement de fichiers |
| `PHP Parse error: syntax error, unexpected end of file, expecting "{" in src/helpers.php on line 13` | La fonction erreur() avait sa première ligne mais pas de corps entre accolades | Corps ajouté : http_response_code, echo e($message), exit | Écrire les accolades { } dès qu'on commence une fonction |
| Fonction `rediger()` dans helpers.php | Faute de frappe : le TP demande `rediriger()` | Fonction renommée `rediriger()` | Recopier les noms exacts du cahier des charges |
| `POST /prets/3/retour` sur un prêt déjà rendu répondait 404 | La requête cherchait seulement les prêts en cours, donc un prêt rendu était traité comme inexistant | Prêt cherché sans condition, puis 404 s'il n'existe pas et 409 s'il est déjà rendu | Choisir le code HTTP selon la cause exacte de l'erreur |
| css/style.css non chargé avec `php -S localhost:8000 -t public` | Avec -t public, seul le dossier public/ est accessible | CSS déplacé dans public/css/ et lien écrit avec url('/css/style.css') | Mettre tout ce que le navigateur doit charger dans public/ |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, routes à paramètres nommés
- **Démarche suivie** :
  1. Dans routes.php, les motifs écrits à la main (`#^/equipements/(\d+)$#`) sont remplacés par des adresses lisibles (`/equipements/{id}`, `/prets/{id}/retour`).
  2. Dans router.php, nouvelle fonction `motif(string $route)` : `preg_replace('#\{[a-z_]+\}#', '(\d+)', $route)` remplace chaque `{nom}` par `(\d+)`, puis on ajoute `#^` au début et `$#` à la fin.
  3. Dans repartir(), la variable de la boucle s'appelle `$route` et le test devient `preg_match(motif($route), $chemin, $trouve)`.
  4. Choix justifiés :
     - `(\d+)` pour tous les paramètres : dans l'application, ce sont tous des identifiants entiers, le routeur les passe déjà dans intval, et /equipements/abc doit rester en 404.
     - preg_replace avec `[a-z_]+` : un seul remplacement marche pour n'importe quel nom ({id}, {equipement_id}...), sans liste à tenir à jour.
     - `^` et `$` : le chemin doit correspondre en entier, sinon /equipements/3/extra serait accepté.
     - Pas de groupes nommés `(?P<id>...)` : l'appel `$action(...)` passe les paramètres dans l'ordre, le nom n'est donc pas utilisé.
- **Résultat** (captures dans `journal/seance-03/captures/`) : liste.png, detail-retour.png (bouton « Enregistrer le retour »), formulaire.png (/prets/nouveau?equipement=3), erreur-404.png (/equipements/999 dans la mise en page). motif() produit exactement les regex écrites à la main en partie 2 (`#^/$#`, `#^/equipements/(\d+)$#`, `#^/prets/(\d+)/retour$#`...). Les tests de la partie 4 donnent les mêmes codes qu'avant : GET /equipements/3 → 200, /equipements/abc → 404, POST /equipements → 405, POST /prets/1/retour → 409, et en plus /equipements/3/extra → 404. Le comportement du site n'a pas changé, seule l'écriture des routes est plus lisible.
- **Limites constatées** : tous les paramètres sont forcément des nombres, on ne peut pas avoir un paramètre texte (par exemple une référence comme VP-001) sans ajouter une syntaxe comme `{ref:texte}`. La regex est reconstruite à chaque requête pour chaque route, ce qui ne pose pas de problème avec 6 routes. Les caractères spéciaux des adresses (comme le point) ne sont pas protégés avec preg_quote, ce qui ne gêne pas tant que les routes n'en contiennent pas.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Toutes les requêtes passent par un seul fichier, public/index.php, qui choisit l'action à lancer selon la méthode et le chemin. À la séance 2, chaque page était un fichier .php appelé directement, et chacune répétait la connexion, l'en-tête, le pied de page et les contrôles.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Parce que le serveur envoie tout fichier qui se trouve dans son dossier racine. Si la base ou src/ étaient dedans, on pourrait les télécharger (on l'a vu en partie 5 avec pret.sqlite). Dans public/ il n'y a que index.php et le CSS.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'adresse demandée après le nom du site, avec les paramètres, par exemple /equipements/3?q=cam. On garde seulement le chemin avec parse_url(..., PHP_URL_PATH), puis rtrim enlève la barre de fin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : l'adresse n'existe pas (/equipements/abc). 405 : l'adresse existe mais pas avec cette méthode (POST sur /equipements).

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() garde en mémoire ce que le gabarit affiche au lieu de l'envoyer tout de suite. ob_get_clean() récupère ce HTML dans la variable $contenu, que layout.php place au milieu de la page.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions sont des fonctions globales toutes dans un seul fichier, rien ne les regroupe.
>
> Les requêtes SQL sont écrites directement dans les actions, au milieu de la validation et de la redirection.

---

## 9. Bilan

- **Une notion maintenant claire** : le chemin d'une requête : index.php → chemin_courant() → repartir() qui choisit l'action → vue() qui met le gabarit dans layout.php.
- **Une notion encore floue** : extract() dans vue(), je comprends qu'il crée des variables à partir du tableau, mais pas encore bien les risques.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-03/src/helpers.php, ligne 19 : `extract($donnees);`.
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions sont des fonctions globales dans un seul fichier actions.php, sans regroupement.
  2. Les requêtes SQL sont au milieu de la logique des actions, et certaines se répètent (liste des équipements disponibles, recherche d'un équipement par id).
  3. La validation du formulaire est mélangée au reste de action_enregistrer, on ne peut pas la réutiliser ailleurs.
- **Question à poser en début de séance 4** : comment regrouper les actions et les requêtes SQL dans des classes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | [x] | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | [x] | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | [x] | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | [x] | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
