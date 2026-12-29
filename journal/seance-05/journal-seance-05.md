# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita |
| **Date** | 29/12/2026 |
| **Durée réelle** | environ 2 h 50 (08:30 → 11:20) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | `d1bb1b2` Séance 5, partie 6 : défi A, API JSON |
| **Système et version de Composer et PHP** | Linux Ubuntu 24.04 et PHP 8.4 et Composer 2.9 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | [x] | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | [x] | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | [x] | ☐ |
| Lire le code source d'une bibliothèque | ☐ | [x] | ☐ | ☐ |
| Comparer code maison et framework | ☐ | [x] | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le chargeur automatique app/autoload.php : remplacé par celui de Composer dès la partie 1.
2. Le routeur App\Core\Router, avec ses expressions régulières : Flight a son propre routeur.
3. Le script tests/modeles.php et sa fonction verifier() : PHPUnit pourrait le remplacer.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:30 | 1 | Section autoload de composer.json (psr-4, App\\ vers app/), composer dump-autoload, suppression de app/autoload.php, vendor/autoload.php chargé dans public/index.php, init.php et tests/modeles.php. vendor/ ajouté au .gitignore. | Écrire App\\ avec deux barres en JSON. Penser à init.php, qui chargeait Database.php à la main. | En JSON, \ s'écrit \\. init.php passe aussi par vendor/autoload.php. php init.php et php tests/modeles.php (19 / 19) fonctionnent. |
| 09:18 | 2 | public/index.php avec Flight::start(), 3 routes Flight dans config/routes.php avec @id:[0-9]+, AccueilController et EquipementController sans héritage, fonctions afficher() et erreur() dans helpers.php. | Enlever l'ancien routeur de index.php et de routes.php. Ajouter use Flight; dans les contrôleurs. Garder les pages dans layout.php. | Flight::render() avec une clé « contenu », puis le layout. Flight::halt() pour les erreurs. Paramètre en string, converti avec (int). |
| 09:40 | 3 | 4 routes des prêts avec @id:[0-9]+, notFound avec Flight::map, PretController sans héritage (query, data, afficher, erreur, Flight::redirect), lien_actif() avec Flight::request()->url. Suppression de Router, Request et Controller. | Relier chaque route à la bonne méthode. Lire les champs du formulaire avec data. Trouver le chemin sans la partie ?q=… pour le menu. | Une méthode par route, testée avec curl. trim((string) ($donnees->champ ?? '')) pour chaque champ. parse_url(…, PHP_URL_PATH) pour le chemin. |
| 10:15 | 4 | Tableau de comparaison séance 4 / séance 5 et conclusion. | Estimer les lignes supprimées pour chaque fonction. | Relecture de Router.php, Request.php, Controller.php et autoload.php de la séance 4, ligne par ligne. |
| 10:27 | 5 | Lecture de net/Route.php, net/Router.php et Engine.php. Tests curl -i sur GET /prets/3/retour et sur une redirection, comparés avec la séance 4. | Suivre le chemin d'une requête à travers trois fichiers de Flight. | grep sur matchUrl, methodNotFound et redirect pour trouver les bonnes lignes, puis un test curl pour confirmer chaque lecture. |
| 10:54 | 6 | Défi A : ApiController avec equipements() et equipement(), routes GET /api/equipements et /api/equipements/@id:[0-9]+, réponses avec Flight::json. | Garder les accents lisibles dans le JSON. Renvoyer une erreur 404 en JSON, et non la page HTML. | Option JSON_UNESCAPED_UNICODE dans Flight::json. Pour un id inconnu, Flight::json([...], 404) puis return. |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la version exacte de chaque bibliothèque installée, ici flightphp/core v3.19.6, avec sa source. On le versionne pour que tout le monde installe exactement les mêmes versions.
>
> composer install installe les versions écrites dans composer.lock. composer update cherche les dernières versions permises par composer.json (ici ^3.19), les installe et réécrit composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée le contrôleur. On lui donne seulement [EquipementController::class, 'detail'], et son Dispatcher fait le new (Dispatcher.php, ligne 341).
>
> Avec int $id, la page donne une erreur 500. Message exact (avec flight.debug) : `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344`.
>
> Flight passe toujours les paramètres d'URL en chaîne, et Dispatcher.php a declare(strict_types=1). PHP ne convertit donc pas "2" en 2. Il faut recevoir string $id et faire (int) $id soi-même.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | Request::methode() et chemin() avec $_SERVER et parse_url | Flight::request()->method et ->url | 8 |
| Correspondance des routes | Tableau de routes, Router::motif() et la boucle de repartir() avec preg_match | Flight::route('GET /chemin', [Classe::class, 'méthode']) | 25 |
| Paramètres d'URL | {id} changé en (\d+), puis array_map('intval') | @id:[0-9]+, reçu en chaîne, converti avec (int) dans le contrôleur | 3 |
| Lecture de GET et POST | Request::get() et post() avec trim($_GET…) | Flight::request()->query et ->data | 8 |
| Rendu des vues | Controller::vue() avec extract, ob_start et require du layout | Flight::render() avec une clé « contenu », dans afficher() | 8 (afficher() en ajoute 5) |
| Réponses 404 et 405 | $chemin_connu dans repartir(), puis erreur(404 ou 405) | notFound pour le 404 (Flight::map), 405 automatique | 8 (erreur() en ajoute 5) |
| Redirection | Controller::rediriger() avec header() et exit | Flight::redirect() (code 303) | 4 |
| Chargement des classes | app/autoload.php avec spl_autoload_register | vendor/autoload.php de Composer (psr-4 dans composer.json) | 12 |

En tout, environ 110 lignes supprimées (Router, Request, Controller, autoload.php), et une dizaine ajoutées dans helpers.php.

> Réponse : Flight s'occupe de toute la partie HTTP : lire la requête, trouver la route, passer les paramètres, afficher une vue, répondre en 404, 405 ou par une redirection. Composer charge les classes.
>
> Restent à ma charge : les modèles et le SQL, la validation dans Pret::valider(), les règles de gestion (14 jours, retards), les gabarits HTML et l'échappement avec e(), la page d'erreur et la mise en page. C'est le cœur de l'application, Flight n'y touche pas.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Les codes 404 et 405 sont les mêmes, mais plusieurs détails changent :
> - la redirection donne 303 au lieu de 302 ;
> - le 405 est un texte brut, avec l'en-tête Allow: POST, OPTIONS ;
> - Flight ne tient pas compte des majuscules : /EQUIPEMENTS/2 donne 200, contre 404 à la séance 4 ;
> - les paramètres arrivent en chaînes, alors que mon routeur les passait déjà en entiers.
>
> Le code source montre ce que la documentation ne dit pas toujours : la regex exacte, les valeurs par défaut (303, insensible à la casse) et l'ordre des vérifications. On sait ainsi pourquoi Flight se comporte comme ça, sans deviner.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil dans le layout. | Oui |
| `GET /equipements/2` | 200, fiche de l'ordinateur portable, lien « Équipements » actif. | Oui |
| `GET /equipements/abc` | 404, la contrainte [0-9]+ refuse « abc ». Page 404 de Flight pour l'instant, la nôtre arrive en partie 3 avec notFound. | Oui pour le code |
| `GET /equipements/999` | 404 avec notre page « Équipement introuvable. ». | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, le formulaire revient avec les messages d'erreur et les valeurs saisies. Un prêt de 15 jours est refusé. | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers /equipements/1. À la séance 4 c'était 302. Les deux mènent à la fiche ; 303 dit clairement au navigateur de faire un GET après le POST. | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, texte de Flight : « Method Not Allowed. Allowed Methods are: POST, OPTIONS ». | Oui pour le code |
| `php tests/modeles.php` | 19 / 19, les modèles n'ont pas changé. | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php, méthode matchUrl(), lignes 151 à 162. Un preg_replace_callback remplace `@id:[0-9]+` par `(?P<id>[0-9]+)`, un groupe nommé. Sans motif, c'est `[^/\?]+`. Ligne 167, la route est testée avec `#^…/?(?:\?…)?$#i` : slash final permis, chaîne de requête permise, et `i` pour ignorer les majuscules.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405, avec `Allow: POST, OPTIONS`. Dans net/Router.php, route(), lignes 285 à 288 : si l'URL correspond mais pas la méthode, la route est gardée dans executedRoute. Puis Engine.php, lignes 700 à 702, appelle methodNotFound(), et _methodNotFound() (ligne 912) répond 405 avec halt().
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 See Other. C'est la valeur par défaut de Engine::_redirect(string $url, int $code = 303), ligne 928. La séance 4 donnait 302 Found, car header('Location: …') met 302 tout seul. Les deux mènent à un GET sur la fiche, mais 303 est fait exprès pour « après un POST ».

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : composer init et composer require flightphp/core faits, vendor/ et composer.lock créés.
- **Prompt envoyé** : « Quelle syntaxe mettre dans les trous de la section autoload ? »
- **Réponse retenue (résumé)** : psr-4, App\\ et app/. Puis composer dump-autoload, app/autoload.php supprimé, vendor/autoload.php chargé dans les trois fichiers, .gitignore remis sur deux lignes.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : vendor/composer/autoload_psr4.php contient bien App\\ vers app ; php init.php crée la base ; php tests/modeles.php : 19 / 19 ; git status ne montre plus vendor/.
- **Apprentissage (une phrase, avec vos mots)** : avec psr-4, Composer fait le même travail que mon chargeur de la séance 4, il suffit de dire quel espace de noms va dans quel dossier.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : routes Flight ajoutées dans routes.php et code Flight ajouté dans index.php, à côté de l'ancien routeur. Avertissement de l'éditeur sur Flight.
- **Prompt envoyé** : « Le Flight a un avertissement qu'il n'est pas importé ? »
- **Réponse retenue (résumé)** : l'avertissement vient de l'éditeur, pas de PHP : use Flight; n'est utile que dans un fichier avec namespace. Puis correction de index.php, routes.php, les deux contrôleurs.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de Engine.php et View.php de Flight (render, halt, notFound) ; curl sur les routes ; essai de int $id ; 19 / 19.
- **Apprentissage (une phrase, avec vos mots)** : avec Flight, je déclare seulement les routes, c'est lui qui crée le contrôleur et lui passe les paramètres en chaînes.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : les 4 routes des prêts ajoutées dans routes.php.
- **Prompt envoyé** : « Guidez-moi étape par étape pour la partie 3 »
- **Réponse retenue (résumé)** : un plan en 7 étapes, puis relier les routes aux bonnes méthodes et écrit PretController, notFound et lien_actif(), et supprimé l'ancien cadre.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : curl sur toutes les routes (200, 303, 404, 405, 409), menu actif, XSS échappé, grep sans $_GET ni $_POST dans les contrôleurs, 19 / 19.
- **Apprentissage (une phrase, avec vos mots)** : Flight remplace mon routeur et mon objet Request, mais les modèles et les vues restent les mêmes.


### Échange n° 4

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : ouverture de Router.php et Route.php de Flight.
- **Prompt envoyé** : « Je passe à la partie 5, veuiller verifier et expliquer l'erreur. »
- **Réponse retenue (résumé)** : les lignes de Route.php, Router.php et Engine.php trouvées et expliquées  les tests curl -i lancés sur la séance 5 et la séance 4.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : relecture des lignes citées dans vendor/ ; curl -i : 405 avec Allow, 303 contre 302 ; /EQUIPEMENTS/2 : 200 contre 404.
- **Apprentissage (une phrase, avec vos mots)** : quand un framework surprend, on lit son code : la réponse y est, avec le numéro de ligne.

### Échange n° 5

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : lecture des 4 défis, choix du A, lecture de Engine::_json() dans vendor/.
- **Prompt envoyé** : « Pour le défi A, compare deux façons de renvoyer du JSON avec Flight : Flight::json() ou json_encode() avec header(). Propose un brouillon d'ApiController avec une route liste et une route détail, et un 404 en JSON pour un id inconnu, en réutilisant mes modèles. Justifie chaque choix. »
- **Réponse retenue (résumé)** : un tableau qui compare les deux façons. Flight::json() est retenu : une ligne, Content-Type et code HTTP mis par Flight, erreurs d'encodage signalées (JSON_THROW_ON_ERROR). Puis un brouillon d'ApiController avec deux routes GET et un 404 en JSON.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Justification des choix** :
  - Flight::json() : il met le bon en-tête et le code HTTP en une ligne, comme Flight::redirect() pour les redirections ;
  - un contrôleur à part : les pages HTML et l'API ne se mélangent pas ;
  - les modèles réutilisés tels quels : la séparation MVC de la séance 4 sert ici ;
  - JSON_UNESCAPED_UNICODE : « Caméra » reste lisible au lieu de « Cam\u00e9ra » ;
  - return après le 404 : Flight::json() n'arrête pas le script.
- **Vérification effectuée (documentation, test, relecture du code)** : curl -i sur les 3 routes (200, 200, 404 avec application/json), JSON validé avec python3 -m json.tool, captures, 19 / 19.
- **Apprentissage (une phrase, avec vos mots)** : avec des modèles bien séparés, ajouter une API ne demande qu'un contrôleur et deux routes.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| vendor/ et data/pret.sqlite listés dans git status | Dans .gitignore, les règles étaient collées sur une seule ligne : `data/*.sqlitedata/*.sqlite`. | Une règle par ligne : `data/*.sqlite` puis `vendor/`. | Après un changement du .gitignore, regarder git status avant git add. |
| `Undefined type 'Flight'` (avertissement de l'éditeur, public/index.php et config/routes.php) | L'extension PHP de VS Code avait indexé le projet avant l'installation de Flight. | « Intelephense: Index workspace ». Dans les contrôleurs, qui ont un namespace, use Flight; est obligatoire. | Réindexer après composer require. Importer Flight dans chaque fichier avec namespace. |
| `EquipementController::detail(): Argument #1 ($id) must be of type int, string given` (test volontaire, Dispatcher.php ligne 344) | Flight passe les paramètres d'URL en chaînes et Dispatcher.php est en strict_types. | detail(string $id) puis (int) $id. | Typer en string les paramètres reçus de l'URL. |
| POST /prets/nouveau réaffichait le formulaire au lieu d'enregistrer le prêt | Les 4 routes des prêts appelaient la méthode formulaire. | Chaque route reliée à sa méthode : enregistrer, retards, retour. | Tester chaque route avec curl juste après l'avoir ajoutée. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON.
- **Démarche suivie** :
  - Lecture de Engine::_json() dans vendor/ : il met le code, l'en-tête Content-Type: application/json, puis écrit le JSON.
  - Un nouveau contrôleur ApiController, séparé des pages HTML, qui réutilise Equipement::tous(), Equipement::trouver() et Pret::deEquipement() sans les changer.
  - Deux routes GET, avec la même contrainte [0-9]+ que pour les pages.
- **Résultat** (captures dans `journal/seance-05/captures/`) : defi-a-api-detail.png et defi-a-api-404.png.
  - /api/equipements : 200, application/json, les 4 équipements.
  - /api/equipements/2 : 200, l'équipement avec ses prêts.
  - /api/equipements/999 : 404, {"erreur":"Équipement introuvable.","id":999}.
  - POST /api/equipements : 405. Les pages HTML répondent comme avant, 19 / 19.
- **Limites constatées** : /api/equipements/abc renvoie la page 404 en HTML, car notFound est commun à tout le site. L'API est en lecture seule et sans authentification.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques dont le projet a besoin, avec leurs versions, et génère un chargeur automatique. Avec psr-4, il charge aussi mes propres classes : plus besoin d'écrire autoload.php.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> vendor/ se reconstruit avec composer install, c'est du code qui n'est pas à moi et qui alourdit le dépôt. composer.lock garde les versions exactes : tout le monde installe la même chose (flightphp/core v3.19.6).

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Avec Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']). Flight transforme le chemin en regex, et si l'URL et la méthode correspondent, il crée le contrôleur et appelle la méthode avec les paramètres en chaînes.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> La redirection : 303 avec Flight, 302 avec mon header() de la séance 4. Aussi, Flight ignore les majuscules : /EQUIPEMENTS/2 marche, alors que mon routeur donnait 404.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> L'accès aux données (modèles et SQL) et la validation des formulaires. Les gabarits HTML avec l'échappement e() restent aussi à écrire.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : on n'écrit plus le routeur, la requête et les réponses, environ 110 lignes en moins, déjà testées par d'autres. Contre : une dépendance à suivre et des comportements cachés (303, majuscules) qu'il faut aller lire dans vendor/.

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle de Composer. composer.json dit ce qu'on veut, composer.lock ce qui est installé, vendor/ se reconstruit.
- **Une notion encore floue** : la fonction de rappel passée à preg_replace_callback dans Route::matchUrl() de Flight.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-05/vendor/flightphp/core/flight/net/Route.php, ligne 167 : `if (!preg_match('#^' . $regex . '(?:\?[\s\S]*)?$#' . (($caseSensitive) ? '' : 'i'), $url, $matches)) {`.
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Système : Ubuntu 24.04.4 LTS.
  2. `docker --version` : Docker version 29.4.1, build 055a478.
  3. `docker run hello-world` : « Hello from Docker! », Docker fonctionne.
- **Question à poser en début de séance 6** : comment faire tourner PHP, Composer et la base SQLite dans un conteneur, et faut-il y mettre vendor/ ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | [x] | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | [x] | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | [x] | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | [x] | ☐ |
| Comparer code maison et framework | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
