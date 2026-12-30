# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita |
| **Date** | 30/12/2026 |
| **Durée réelle** | environ 4 h (08:30 → 10:35, pause, puis 11:50 → 13:45) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | `957d173` Séance 6, partie 6 : défi B, contrôle de santé |
| **Système et version de Docker** | Linux Ubuntu 24.04 et Docker 29.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | [x] | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | [x] | ☐ |
| Écrire un fichier Docker Compose | ☐ | [x] | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | [x] | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | [x] | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
> `docker --version` : Docker version 29.4.1, build 055a478
>
> `docker run hello-world` : « Hello from Docker! This message shows that your installation appears to be working correctly. » Docker fonctionne.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:30 | 1 | Copie de seance-05 en seance-06 sans vendor/, dossier docker/. Commandes hello-world, php -v, php -m, docker images, docker ps -a. composer install et tests/modeles.php lancés dans des conteneurs (19 / 19). | Sous Linux, le conteneur écrit vendor/ en tant que root. Avertissement de Composer : le composer.lock ne suivait plus composer.json. | --user "$(id -u):$(id -g)" pour garder vendor/ à mon nom. composer update --lock pour remettre composer.lock à jour, sans changer de version. |
| 09:16 | 2 | docker/apache.conf et docker/entrypoint.sh créés, trous du Dockerfile remplis (php, public, application, install, 80, /usr/local/bin/entrypoint.sh), .dockerignore créé. docker build puis docker run -p 8080:80. | Trouver le nom à donner à a2enconf. Comprendre le lien entre ENTRYPOINT et CMD. | a2enconf prend le nom du fichier de conf-available/ sans .conf. composer install lit composer.lock. Docker lance entrypoint.sh, puis exec "$@" démarre apache2-foreground. |
| 09:52 | 3 | docker-compose.yml (service web, port 8080:80, DB_FILE, volume donnees). config/config.php lit DB_FILE avec getenv(). Scénario up, prêt créé, down, up, puis down -v. | Lire DB_FILE dans l'environnement tout en gardant la valeur imposée par tests/modeles.php. | define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite') à l'intérieur du if (!defined(...)). Tests sur la machine et dans Docker après le changement. |
| 10:13 | 4 | Expérience A : avec volume (down puis up -d), avec down -v, puis sans volume (lignes volumes en commentaire), volume rétabli. docker volume inspect seance-06_donnees. | Mettre en commentaire les bonnes lignes du YAML sans casser l'indentation. Distinguer ce que supprime down et down -v. | Un # devant les 4 lignes du volume, puis le fichier remis à l'identique. Après chaque essai, lecture des logs et de la fiche du vidéoprojecteur. |
| 11:50 | 5 | Expérience B : deux constructions sans modification, puis après modification d'une vue, puis de composer.json (fichiers remis ensuite). docker history et docker images. | Repérer les couches recalculées dans la sortie de docker build. Un premier essai sur la vue était tout en CACHED : le même contenu avait déjà été construit. | docker build --progress=plain : chaque étape affiche CACHED ou DONE. Une modification nouvelle de la vue pour le vrai essai. |
| 13:02 | 6 | Défi B : healthcheck dans docker-compose.yml (curl sur http://localhost/ toutes les 10 s). États observés avec docker compose ps : starting, healthy, unhealthy, puis healthy. | Choisir la commande du test et provoquer une vraie panne pour voir unhealthy. Renommer vendor/ ne cassait rien, car OPcache gardait les fichiers PHP en mémoire. | curl -f, qui sort en erreur dès qu'une page répond 400 ou plus. Panne simulée en renommant public/index.php (Apache répond 403), puis fichier remis. |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

| Commande | Sortie (résumé) | Interprétation |
|---|---|---|
| `docker run --rm hello-world` | « Hello from Docker! » | Test que Docker fonctionne : le client parle au démon, qui télécharge l'image et lance le conteneur. |
| `docker run --rm php:8.3-cli php -v` | « Unable to find image… Pulling », puis PHP 8.3.38 (cli) | L'image n'était pas sur ma machine, Docker l'a téléchargée d'abord. Ensuite php -v affiche la version de PHP **du conteneur** : 8.3.38, alors que j'ai PHP 8.4 sur ma machine. |
| `docker run --rm php:8.3-cli php -m` | Core, ctype, curl, json, mbstring, PDO, pdo_sqlite, sqlite3, OPcache… | La liste des extensions PHP présentes dans l'image. pdo_sqlite y est, donc mon application peut tourner dedans. |
| `docker images` | hello-world (25,9 kB), php:8.3-cli (750 MB), et les images de mes autres projets | Les images téléchargées ou construites, avec leur taille. |
| `docker ps -a` | Le conteneur hello-world de mon premier essai, « Exited (0) », et les conteneurs de mes autres projets | Tous les conteneurs, même arrêtés. Les conteneurs lancés avec --rm n'y sont pas : ils ont été supprimés à la fin. |
| `docker run --rm -v "$(pwd)":/app -w /app composer:2 install` | Installing flightphp/core (v3.19.6), Generating autoload files | Composer tourne dans un conteneur et crée vendor/ dans mon dossier seance-06, sans Composer installé sur ma machine. |
| `docker run --rm -v "$(pwd)":/app -w /app php:8.3-cli php tests/modeles.php` | 19 / 19 vérifications réussies | Mes tests passent aussi avec PHP 8.3 dans un conteneur. |

> Réponse : --rm supprime le conteneur dès qu'il s'arrête. Sans lui, il reste dans docker ps -a, comme mon premier hello-world.
>
> -v monte un dossier de ma machine dans le conteneur : "$(pwd)":/app veut dire que mon dossier courant apparaît dans /app. Ce que le conteneur y écrit (vendor/) arrive dans mon dossier. -w /app choisit ce dossier comme dossier de travail.
>
> La version peut différer car le conteneur a son propre PHP, isolé de celui de ma machine. Ce qui compte, c'est la version de l'image (php:8.3-cli), la même pour tous ceux qui lancent la commande. Mon code marche en 8.3 comme en 8.4.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : Les dépendances changent rarement, le code souvent. En copiant d'abord composer.json et composer.lock, la couche composer install reste en cache tant que ces deux fichiers ne changent pas. Une modification d'une vue ne relance donc pas l'installation de Flight.
>
> À la deuxième construction sans modification, toutes les étapes sont marquées CACHED (12 étapes). La construction prend environ 6 secondes, presque tout pour vérifier l'image de base sur Docker Hub.
>
> Apache sert public/ pour que seuls index.php et css/ soient accessibles. Testé : /composer.json, /config/config.php, /vendor/autoload.php et /schema.sql donnent 404. La configuration, le code et la base restent hors de portée du navigateur, comme avec php -S … -t public.

**Explication ligne par ligne des fichiers fournis (partie 2)**

`docker/apache.conf` :

| Ligne | Rôle |
|---|---|
| `<Directory /var/www/html/public>` | Les règles qui suivent s'appliquent au dossier public/ du conteneur. |
| `AllowOverride None` | Apache ignore les fichiers .htaccess : toute la configuration est ici. |
| `Require all granted` | Tout le monde peut lire ce dossier. |
| `FallbackResource /index.php` | Une adresse qui ne correspond à aucun fichier est envoyée à index.php, donc au routeur de Flight. |
| `</Directory>` | Fin du bloc. |

`docker/entrypoint.sh` :

| Ligne | Rôle |
|---|---|
| `#!/bin/sh` | Le script est lancé par le shell sh. |
| `set -e` | Le script s'arrête à la première commande en erreur. |
| `cd /var/www/html` | On se place dans le dossier de l'application, pour que init.php et data/ soient trouvés. |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Si le fichier de la base n'existe pas. ${DB_FILE:-…} prend la variable DB_FILE, ou data/pret.sqlite si elle est vide. |
| `echo "Première exécution : création de la base"` | Message visible dans docker compose logs. |
| `runuser -u www-data -- php init.php` | Crée la base en tant que www-data, l'utilisateur d'Apache, pour qu'Apache puisse ensuite y écrire. |
| `fi` | Fin du if. |
| `exec "$@"` | Remplace le script par la commande reçue, ici CMD apache2-foreground. Apache devient le processus principal du conteneur. |

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Le même code tourne à plusieurs endroits : sur ma machine, dans le conteneur, chez un autre étudiant. Avec l'environnement, chacun donne son chemin ou ses mots de passe sans modifier ni versionner le code. Sans variable, la valeur par défaut garde l'application utilisable sans Docker.
>
> docker compose down arrête et supprime les conteneurs et le réseau, mais garde le volume donnees : au up suivant, le prêt est toujours là. docker compose down -v supprime aussi le volume : la base est recréée vide, avec les 4 équipements de départ.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : docker volume inspect seance-06_donnees donne Mountpoint=/var/lib/docker/volumes/seance-06_donnees/_data, avec le pilote local. C'est un dossier géré par Docker, en dehors de mon projet.
>
> Ce qui change pendant que l'application tourne mérite un volume : ici la base SQLite data/pret.sqlite, avec les prêts. Plus tard, des fichiers envoyés par les utilisateurs ou des journaux. Le code, lui, est déjà dans l'image.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : COPY . . change dès qu'un fichier du projet change. Toutes les couches qui suivent seraient donc recalculées, y compris composer install. À chaque modification d'une vue, Docker retéléchargerait Flight : environ 27 s au lieu de 2,5 s dans mes essais. Dans l'ordre actuel, composer install n'est relancé que si composer.json ou composer.lock change.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | 200 sur /, prêt créé (303 vers /equipements/1). Dans le conteneur, DB_FILE=/var/www/html/data/pret.sqlite. | Oui |
| Logs du premier démarrage : création de la base | « Première exécution : création de la base » puis « Base créée : 4 équipements ». | Oui |
| Logs d'un second démarrage : pas de recréation | Seulement les lignes d'Apache, pas de création de la base. | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Oui, le prêt d'Aina est toujours sur la fiche du vidéoprojecteur. Le volume seance-06_donnees existe toujours après down. | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Volume supprimé, base recréée au démarrage, le prêt a disparu. | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | 200 sur /, /equipements/2 et /api/equipements, avec la base de data/. Testé sur un autre port, car 8000 était déjà utilisé sur ma machine. | Oui |
| `php tests/modeles.php` sur la machine hôte | 19 / 19 vérifications réussies. | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
  - Avec volume : prêt créé, down puis up -d, le prêt est toujours là. Les logs ne montrent pas de création de base.
  - Avec down -v : le volume est supprimé. Au démarrage, « Première exécution : création de la base » et « Base créée : 4 équipements ». Le prêt a disparu.
  - Sans volume : le prêt existe tant que le conteneur vit. Après down et up -d, il a disparu et la base est recréée, car la base était dans le conteneur, supprimé par down.
  - Volume rétabli ensuite : docker-compose.yml identique à la version commitée.
- **Expérience B : durée de la 2e construction sans modification** : environ 2 s, les 12 étapes après FROM sont en CACHED.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - Vue modifiée (app/Views/accueil.php) : étapes 1 à 9 en CACHED, étapes 10 à 13 recalculées (COPY . ., dump-autoload, entrypoint, chmod). Environ 2,5 s.
  - composer.json modifié (ajout d'une description) : étapes 1 à 7 en CACHED, étapes 8 à 13 recalculées, dont composer install en 24,9 s. Environ 27 s en tout.
  - Les deux fichiers ont été remis à l'identique après l'essai.
- **Expérience B : taille de l'image et couche la plus lourde** : docker images : 775 MB sur le disque (196 MB compressés). La couche la plus lourde vient de l'image de base php:8.3-apache : 365 MB, un apt-get install des outils de compilation de PHP. Parmi mes propres couches, la plus lourde est l'apt-get install de git et unzip : 38 MB. Mon code (COPY . .) ne pèse que 164 kB et vendor/ 492 kB.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : hello-world, php -v, php -m, docker images et docker ps -a lancés seule, avec mon interprétation de chacun.
- **Prompt envoyé** : « Mon interprétation des commandes de la partie 1 est-elle juste ? Aidez-moi pour les deux docker run avec -v. »
- **Réponse retenue (résumé)** : précision sur php -v : il affiche la version de PHP du conteneur, c'est docker run qui télécharge l'image quand elle manque. Les deux derniers run lancés avec --user pour que vendor/ ne soit pas à root, et composer update --lock pour l'avertissement du lock.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : sortie « Unable to find image… Pulling » avant php -v ; ls -ld vendor (à mon nom) ; 19 / 19 dans le conteneur ; plus d'avertissement après update --lock.
- **Apprentissage (une phrase, avec vos mots)** : un conteneur apporte son propre PHP, donc tout le monde teste le projet avec la même version, sans rien installer à part Docker.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : apache.conf et entrypoint.sh créés, premiers trous du Dockerfile remplis (PHP, root, start, run).
- **Prompt envoyé** : « Guidez-moi étape par étape pour la partie 2 »
- **Réponse retenue (résumé)** : un indice pour chaque trou , le contenu du .dockerignore et les étapes build, run, rebuild.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : logs « Première exécution : création de la base » ; curl sur localhost:8080 (200, 303, 404, 405, JSON) ; docker exec : vendor/ reconstruit, ni .git ni Dockerfile dans l'image, data/ à www-data ; 2e build tout en CACHED.
- **Apprentissage (une phrase, avec vos mots)** : un Dockerfile se lit de haut en bas comme une recette, et l'ordre des lignes décide de ce qui reste en cache.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Structuration de docker-compose et config.php.
- **Prompt envoyé** : « expliquez-moi étape par étape pour la partie 3 du docker-compose et l'erreur dans le config.php »
- **Réponse retenue (résumé)** : la structure du docker-compose.yml expliquée clé par clé, l'idée de getenv() avec ?: pour config.php.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : logs du premier et du second démarrage, prêt présent après down, absent après down -v, 19 / 19 sur la machine, application sans Docker, aucun chemin personnel ni mot de passe dans les fichiers.
- **Apprentissage (une phrase, avec vos mots)** : le conteneur peut disparaître, les données restent dans le volume tant qu'on n'utilise pas down -v.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : lecture des 4 étapes de l'expérience A et du docker-compose.yml de la partie 3.
- **Prompt envoyé** : « Pour l'expérience A, quelles lignes du docker-compose.yml dois-je mettre en commentaire pour l'essai sans volume, et comment trouver où Docker range le volume ? »
- **Réponse retenue (résumé)** : mettre un # devant les 4 lignes du volume (volumes: et - donnees… dans le service, volumes: et donnees: en bas), en gardant l'indentation. docker volume inspect seance-06_donnees, champ Mountpoint.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : présence du prêt sur la fiche après chaque essai, logs du démarrage, git diff vide sur docker-compose.yml après rétablissement.
- **Apprentissage (une phrase, avec vos mots)** : sans volume, les données meurent avec le conteneur ; avec un volume, elles restent jusqu'à down -v.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : deux docker build de suite, la deuxième beaucoup plus rapide.
- **Prompt envoyé** : « Comment voir quelles couches sont recalculées à chaque docker build, et comment trouver la couche la plus lourde avec docker history ? »
- **Réponse retenue (résumé)** : docker build --progress=plain affiche CACHED ou DONE pour chaque étape ; docker history montre la taille de chaque couche, à trier pour trouver la plus lourde.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : les trois constructions comparées étape par étape, git status propre après avoir remis la vue et composer.json.
- **Apprentissage (une phrase, avec vos mots)** : Docker recalcule tout ce qui vient après la première couche modifiée, donc ce qui change souvent va à la fin du Dockerfile.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : lecture des 4 défis, choix du B.
- **Prompt envoyé** : « Pour le défi B, quelle commande mettre dans le healthcheck pour tester la page /, avec quels délais, et comment simuler une panne pour voir l'état unhealthy ? »
- **Réponse retenue (résumé)** : curl -fsS sur http://localhost/ avec interval, timeout, retries et start_period ; une panne simulée en renommant public/index.php.
- **Réponse rejetée ou modifiée, avec la raison** : la première idée de panne (renommer vendor/) a été abandonnée : la page répondait encore 200 à cause d'OPcache.
- **Justification des choix** :
  - curl : déjà présent dans l'image, rien à installer ;
  - -f : curl échoue si la page répond 400 ou plus, sinon une page d'erreur passerait pour un succès ;
  - -sS et -o /dev/null : rien d'inutile dans les journaux de santé, sauf le message d'erreur ;
  - http://localhost/ : le test tourne dans le conteneur, Apache y écoute sur le port 80 ;
  - start_period 10s : laisse le temps à entrypoint.sh de créer la base au premier démarrage ;
  - retries 3 : une lenteur passagère ne suffit pas à déclarer le service malade.
- **Vérification effectuée (documentation, test, relecture du code)** : docker compose config -q (YAML valide), docker compose ps aux quatre moments, docker inspect pour lire le nombre d'échecs et le message de curl.
- **Apprentissage (une phrase, avec vos mots)** : « Up » veut seulement dire que le conteneur tourne, le healthcheck dit si l'application répond vraiment.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: The lock file is not up to date with the latest changes in composer.json.` (composer install dans le conteneur) | La section autoload a été ajoutée à composer.json à la séance 5, après la création de composer.lock. L'empreinte du lock ne correspondait plus. | composer update --lock : seule l'empreinte change, Flight reste en v3.19.6. | Relancer composer update --lock (ou composer validate) après chaque modification de composer.json. |
| `AH00558: apache2: Could not reliably determine the server's fully qualified domain name, using 172.17.0.2` (logs du conteneur) | Simple avertissement : Apache n'a pas de directive ServerName et prend l'adresse IP du conteneur. | Aucune correction nécessaire, le site répond normalement. | On peut l'enlever en ajoutant ServerName localhost à la configuration d'Apache. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé.
- **Démarche suivie** :
  - Vérification que curl est présent dans l'image php:8.3-apache (curl 8.14.1).
  - Ajout d'un bloc healthcheck au service web : `curl -fsS -o /dev/null http://localhost/`, interval 10s, timeout 3s, retries 3, start_period 10s.
  - Panne simulée dans le conteneur en renommant public/index.php, puis fichier remis.
- **Résultat** (captures dans `journal/seance-06/captures/`) :
  - Au démarrage : « Up Less than a second (health: starting) ».
  - Après le premier test : « Up 14 seconds (healthy) ».
  - Pendant la panne : / répond 403, et après 3 échecs : « (unhealthy) », avec le message « curl: (22) The requested URL returned error: 403 ».
  - Fichier remis : retour à « (healthy) » au test suivant.
- **Limites constatées** : le contrôle vérifie seulement que la page / répond. Il ne vérifie pas que la base est lisible en écriture. Compose affiche unhealthy, mais ne redémarre pas le conteneur tout seul.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Une image est un modèle figé, construit avec le Dockerfile (pret-materiel). Un conteneur est une image en train de tourner, qu'on peut arrêter et supprimer (seance-06-web-1).

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume garde des données en dehors du conteneur, elles survivent à sa suppression. Exemple : la base SQLite data/pret.sqlite dans le volume donnees.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Chaque instruction donne une couche en cache. Dès qu'une couche change, toutes les suivantes sont recalculées. Si composer install vient avant COPY . ., modifier une vue prend 2,5 s au lieu de 27 s.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Le même code tourne partout sans être modifié : sur ma machine, dans Docker, chez un autre. Les chemins et les mots de passe restent hors du dépôt.

**5. À quoi sert un fichier `.dockerignore` ?**

> Il dit ce qui ne doit pas être envoyé dans l'image : .git, vendor/, les bases .sqlite, le Dockerfile et docker-compose.yml. L'image est plus légère et ne contient pas mes données locales.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : tout le monde lance le projet avec la même version de PHP, avec une seule commande, docker compose up. Limite : l'image pèse 775 MB, et il faut comprendre volumes et cache pour ne pas perdre de données.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre docker compose down et down -v, et pourquoi la base doit être dans un volume.
- **Une notion encore floue** : le cache de construction, qui réutilise parfois une couche construite plus tôt avec le même contenu.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-06/Dockerfile, ligne 4 : `RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf`.
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier lu par PHP ; un serveur est un programme à part, auquel on se connecte avec une adresse, un port, un utilisateur et un mot de passe.
  2. Un serveur gère mieux plusieurs utilisateurs qui écrivent en même temps ; SQLite bloque le fichier pendant une écriture.
  3. Avec Docker, le serveur sera un deuxième service dans Compose, avec son propre volume, et le mot de passe passera par les variables d'environnement.
- **Question à poser en début de séance 7** : comment l'application attend-elle que PostgreSQL soit prêt avant de créer la base ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | [x] | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | [x] | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | [x] | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | [x] | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
