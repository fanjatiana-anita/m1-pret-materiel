# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita |
| **Date** | 28/12/2026 |
| **Durée réelle** | environ 3 h 20 (08:25 → 11:45) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `bbff25f` Séance 4, partie 6 : défi B, prêts en retard |
| **Système et version de PHP** | Linux Ubuntu 24.04 et PHP 8.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | [x] | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | [x] | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | [x] | ☐ |
| Écrire un test automatisé simple | ☐ | [x] | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | [x] | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

1. Les actions sont des fonctions globales dans un seul fichier : traitée par les contrôleurs (des classes qui regroupent les actions).
2. Les requêtes SQL sont au milieu des actions et se répètent : traitée par les modèles Equipement et Pret.
3. La validation est mélangée au reste de l'action : traitée en partie 3, avec la validation regroupée dans le modèle.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:25 | 1 | Trous de app/Core/Database.php (connexion, $pdo) et de app/Models/Equipement.php (Models, static, fetch) ; méthodes tous, disponibles, estDisponible et decompte ; init.php mis à jour | trouver() renvoyait fetchAll() au lieu de fetch() ; init.php chargeait encore src/config.php de la séance 3 | fetch() pour une seule ligne, init.php qui utilise config/config.php et Database::connexion() ; toutes les méthodes testées |
| 09:21 | 2 | app/autoload.php complété (préfixe App\\, remplacement de \\ par /), public/index.php complété (new Request()), essai.php qui affiche Equipement::tous() sans require de classe, puis supprimé | autoload.php s'est mal formé | test du fichier mal nommé |
| 09:30 | 3 | Request, Controller, Router, modèle Pret, 3 contrôleurs, vues dans app/Views. Suppression de src/ et templates/. | Découper actions.php en contrôleurs et modèles. | Avancer classe par classe et tester chaque route. Le SQL et la validation vont dans les modèles. |
| 09:51 | 4 | Script tests/modeles.php : base temporaire, fonction verifier(), 14 vérifications sur Equipement et Pret, code de sortie 1 en cas d'échec. | Définir DB_FILE avant la config : PHP refusait de la définir deux fois. Compter les échecs dans verifier(). | Dans config.php, DB_FILE n'est défini que s'il n'existe pas. Un compteur global d'échecs utilisé à la fin pour exit(). |
| 10:06 | 5 | Règle des 14 jours ajoutée dans Pret::valider(), 2 vérifications de plus dans tests/modeles.php (16 / 16). Audit avec les 3 grep. | Calculer le nombre de jours entre deux dates. Choisir entre > 14 et >= 14. | DateTime et diff()->days. Un prêt de 14 jours passe, 15 jours est refusé, avec un test pour chaque cas. |
| 11:30 | 6 | Défi B : Pret::enRetard(), action retards() dans PretController, route GET /prets/retards, vue retards.php, lien « Retards » dans le menu, 3 vérifications de plus (19 / 19). | Calculer les jours de retard. Écrire un test qui reste juste quel que soit le jour où on le lance. | julianday() de SQLite pour les jours, et la date du jour passée depuis PHP. Le test utilise le prêt de Hery (retour prévu le 20/12/2026), toujours en retard, puis le rend. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une méthode veut dire qu'on l'appelle sur la classe, sans créer d'objet avec new : Equipement::trouver(3).
>
> La connexion est gardée dans une propriété statique parce qu'elle appartient à la classe et pas à un objet : tous les appels à Database::connexion() partagent la même, elle n'est créée qu'une fois par requête (comme le static $pdo de la séance 3).
>
> self:: désigne la classe elle-même, pour les propriétés et méthodes statiques. $this-> désigne l'objet en cours, il n'existe que dans une méthode non statique.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur quand le code utilise une classe qui n'est pas encore chargée, par exemple au premier Equipement::tous(), puis pour Database à l'intérieur. Une fois la classe chargée, il ne l'appelle plus pour elle.
>
> Si le nom du fichier ne correspond pas au nom de la classe, is_file() ne trouve rien, aucun fichier n'est chargé, et PHP s'arrête avec « Class "App\Models\Equipement" not found ». Je l'ai vu en renommant Equipement.php en equipement.php : sous Linux, les majuscules comptent.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est publique car le routeur l'appelle de l'extérieur, pour le 404 et le 405.
>
> Avec la validation dans le modèle, les règles sont à un seul endroit. On peut les réutiliser et les tester sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : On ne peut pas tester les contrôleurs, le routeur, les vues et les redirections. Ils ont besoin d'une vraie requête HTTP ($_GET, $_POST, header(), exit, HTML). Pour eux, il faut lancer le serveur et utiliser curl ou le navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un seul fichier pour la règle : app/Models/Pret.php. J'ai aussi ajouté deux vérifications dans tests/modeles.php.
>
> À la séance 2, il fallait aussi un seul fichier, formulaire.php. Mais il fallait trouver la validation au milieu du HTML et du SQL, puis tester à la main dans le navigateur. Ici, la règle est au bon endroit et le test la vérifie en une commande.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 14 écrites, 14 réussies, code de sortie 0. Avec un échec volontaire : 13 / 14 et code 1. La vraie base n'a pas changé. | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Rien ne s'affiche. | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Rien ne s'affiche. | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Rien ne s'affiche. | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | /, /equipements, /equipements/1, /prets/nouveau : 200. /equipements/999 et /inconnue : 404. POST / : 405. Prêt valide : 302. Retour déjà fait : 409. | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : dans Pret::valider(), si le retour prévu est à plus de 14 jours de la sortie, le message « Un prêt ne peut pas dépasser 14 jours. » s'affiche. Un seul fichier : app/Models/Pret.php, plus deux tests dans tests/modeles.php. Aucun contrôleur ni aucune vue à changer.
- **Même modification dans la séance 2 : fichiers concernés** : formulaire.php, où la validation est mélangée avec le HTML et l'INSERT. Pas de test possible sans navigateur.
- **Conclusion sur la séparation des responsabilités** : une règle de gestion se change dans le modèle seulement. On sait où la chercher et on peut la tester tout de suite.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : trous de Database.php remplis justes (connexion, $pdo) ; dans Equipement.php, namespace et static justes mais fetchAll() au lieu de fetch() ;
- **Prompt envoyé** : « J'ai fait les méthodes, vérifiez si tout est correct »
- **Réponse retenue (résumé)** : trouver() doit renvoyer une seule ligne ou false, donc fetch() et pas fetchAll() ; explication de ce que doit faire chaque méthode du 1.3 (SQL et valeur renvoyée), avec PDO::FETCH_KEY_PAIR pour decompte()
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de mon code avec les explications
- **Apprentissage (une phrase, avec vos mots)** : fetch() lit une seule ligne et renvoie false s'il n'y en a pas, fetchAll() renvoie toujours une liste, même vide.


### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : essais sur autoload.php et index.php, mais les trous étaient toujours vides dans les fichiers enregistrés et essai.php n'existait pas
- **Prompt envoyé (résumé)** : « Je passe à la partie 2, est-ce correct ? », puis « Guidez-moi étape par étape ce qui ne vas pas dans autoload.php »
- **Réponse retenue (résumé)** : autoload.php  recorriger
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : php -l sur les deux fichiers ; php init.php puis php essai.php : les 4 équipements s'affichent sans aucun require de classe ; Equipement.php renommé en equipement.php : « Class "App\Models\Equipement" not found », puis remis ; essai.php supprimé
- **Apprentissage (une phrase, avec vos mots)** : le chargeur transforme le nom de la classe en chemin de fichier (App\Models\Equipement → app/Models/Equipement.php), donc le fichier doit porter exactement le nom de la classe.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : début de la classe Request.
- **Prompt envoyé (résumé)** : « Guidez-moi étape par étape pour corriger ce qui est incorrect.
- **Réponse retenue (résumé)** : plan classe par classe, puis classes, modèle Pret et contrôleurs écrits.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : toutes les routes testées, mêmes codes qu'à la séance 3.
- **Apprentissage (une phrase, avec vos mots)** : le contrôleur lit la requête et choisit la vue, le modèle s'occupe des données et des règles.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : lecture des 5 points du TP.
- **Prompt envoyé (résumé)** : « Je passe à la partie 4, est-ce correct ? ».
- **Réponse retenue (résumé)** : le piège de DB_FILE déjà défini dans config.php, puis le script de test écrit.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : 14 / 14, un échec volontaire donne le code 1, la vraie base reste la même.
- **Apprentissage (une phrase, avec vos mots)** : on teste les modèles sur une base temporaire pour ne jamais toucher aux vraies données.

### Échange n° 5

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : lecture des 4 défis, choix du B.
- **Prompt envoyé (résumé)** : « Je passe à la partie 6, est-ce correct ? ».
- **Réponse retenue (résumé)** :: méthode du modèle et 3 tests.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Justification des choix** :
  - le SQL dans le modèle, pour garder les contrôleurs sans requête ;
  - la date du jour donnée par PHP, comme dans rendre(), pour que les deux méthodes utilisent la même date ;
  - julianday() pour avoir les jours de retard directement dans le résultat ;
  - une route GET, car la page ne fait que lire.
- **Vérification effectuée (documentation, test, relecture du code)** : 19 / 19, curl (200 et 405), validation HTML, capture, cas sans retard.
- **Apprentissage (une phrase, avec vos mots)** : une nouvelle page se construit en ajoutant un morceau dans chaque couche, sans toucher au reste.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Failed opening required '.../seance-04/src/config.php'` (init.php, ligne 2) | init.php copié de la séance 3, alors que la configuration est maintenant dans config/config.php | require de config/config.php et app/Core/Database.php, Database::connexion() à la place de connecter() | Après un déplacement de fichiers, relancer php init.php tout de suite |
| trouver(999) aurait renvoyé `[]` au lieu de `false` (repéré à la relecture) | fetchAll() renvoie toujours une liste | fetch() | fetch() pour une ligne, fetchAll() pour une liste |
| `PHP Fatal error: Uncaught Error: Class "App\Models\Equipement" not found` (test volontaire) | Fichier renommé en equipement.php, alors que le chargeur cherche Equipement.php | Nom du fichier remis | Le fichier porte exactement le nom de la classe, majuscules comprises |
| app/autoload.php vide et public/index.php revenu à la version de la séance 3 avant le commit | Fichiers remplacés par erreur | Fichiers réécrits selon le TP | Vérifier git status et git diff avant de commiter |
| Constante DB_FILE définie deux fois (test, puis config.php) | config.php utilisait const, qui ne vérifie pas si la constante existe déjà. | `if (!defined('DB_FILE')) define(...)` dans config.php. | Laisser une constante modifiable quand un test doit la changer. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, les prêts en retard.
- **Démarche suivie** : une couche à la fois, comme le MVC le demande.
  - Modèle : Pret::enRetard() cherche les prêts non rendus dont le retour prévu est avant aujourd'hui. Une jointure ajoute la référence et la désignation, julianday() calcule les jours de retard.
  - Contrôleur : retards() appelle le modèle et envoie la liste à la vue.
  - Vue : retards.php affiche un tableau, ou « Aucun prêt en retard ».
  - Route GET /prets/retards et lien dans le menu.
- **Résultat** (captures dans `journal/seance-04/captures/`) : defi-b-retards.png. Le prêt de Hery s'affiche avec 8 jours de retard. GET donne 200, POST donne 405. Après le retour du prêt, la page affiche « Aucun prêt en retard ». 19 / 19 vérifications, les 3 grep n'affichent toujours rien.
- **Limites constatées** : la page n'envoie pas de rappel à l'emprunteur. Elle se base sur la date du serveur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle lit et écrit les données et applique les règles, comme Pret::valider(). La vue affiche le HTML avec les données reçues. Le contrôleur lit la requête, appelle le modèle et choisit la vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur et la vue ne font pas de SQL, seul le modèle parle à la base. Le modèle ne produit pas de HTML et ne lit pas $_GET ni $_POST.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur charge une classe au moment où on l'utilise, sans require. Il enlève le préfixe App\, remplace les \ par des / et ajoute .php : App\Models\Pret devient app/Models/Pret.php.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est plus rapide et ça se relance en une commande après chaque changement. On vérifie les règles directement, sur une base temporaire, sans toucher aux vraies données.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static s'appelle sur la classe, sans objet : Equipement::trouver(3) ou Database::connexion(). Une méthode d'instance a besoin d'un objet créé avec new et utilise $this : $this->requete->get('q') dans les contrôleurs, ou $routeur->repartir().

**6. Deux limites de ce MVC fait maison**

> Tout le code du cadre (routeur, chargeur, requête) est à écrire et à maintenir nous-mêmes. Il manque des choses comme la protection CSRF, les sessions, les messages flash ou un vrai outil de test.

---

## 9. Bilan

- **Une notion maintenant claire** : qui fait quoi dans le MVC. Une nouvelle règle va dans le modèle, une nouvelle page demande un morceau dans chaque couche.
- **Une notion encore floue** : l'appel dynamique dans le routeur, avec un nom de classe et de méthode pris dans des variables.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-04/app/Core/Router.php, ligne 33 : `$controleur->$methode(...array_map('intval', $trouve));`.
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargeur automatique app/autoload.php (Composer le fait avec PSR-4).
  2. Le routeur App\Core\Router, avec ses expressions régulières.
  3. Le script tests/modeles.php et sa fonction verifier() (PHPUnit).
- **Question à poser en début de séance 5** : comment Composer remplace notre chargeur automatique, et faut-il changer les espaces de noms ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | [x] | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | [x] | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | [x] | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | [x] | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
