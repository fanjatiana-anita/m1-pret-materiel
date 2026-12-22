# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita|
| **Date** | 22/12/2026 |
| **Durée réelle** | environ 3 h (12:15 → 15:15) |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `a2b1092` Séance 2 : défi B, journal et bilan |
| **Système et version de PHP** | Linux Ubuntu 24.04 et PHP 8.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | [x] | ☐ |
| Connexion et requêtes avec PDO | ☐ | [x] | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | [x] | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | [x] | ☐ |
| Échappement et failles XSS | ☐ | [x] | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 12:15 | 1 | Trous complétés dans schema.sql, inc/db.php et init.php, base créée avec php init.php, .gitignore pour ne pas versionner l:e fichier .sqlite | Je ne me souvenais plus de certaines parties de PDO ; erreur « PDO::connect(): Argument #1 ($dsn) must be a valid data source name » | REFERENCES pour la clé étrangère, exec à la place de connect pour lancer le SQL du fichier. Résultat : « Base créée : 4 équipements » |
| 12:35 | 2 | liste.php : tableau rempli par la base avec query et fetchAll, pastille de couleur selon l'état, message « Aucun équipement » si la liste est vide, liens de navigation passés en .php | Je ne me souvenais plus de l'écriture des tableaux en PHP ; erreur de syntaxe ligne 54 à cause de empty et du HTML écrit dans le bloc PHP | Tableau associatif $pastille (état => couleur), empty($equipements), syntaxe if: / else: / endif; avec ?> avant chaque morceau de HTML |
| 13:05 | 3 | formulaire.php : liste des équipements disponibles lue dans la base, présélection avec ?equipement=, validation côté serveur, erreurs affichées avec les valeurs conservées, prêt enregistré et état changé dans une transaction, redirection vers liste.php | Colonne status au lieu de etat ; je ne savais pas comment organiser le traitement du POST | Correction de la requête, puis code du traitement |
| 13:35 | 4 | detail.php : fiche de l'équipement lue avec une requête préparée, pastille selon l'état, historique du plus récent au plus ancien avec « rendu le » ou « retour prévu », message et code 404 si l'id est faux, bouton Emprunter seulement si disponible ; redirection de formulaire.php vers detail.php?id= | Erreur de syntaxe sur endif, page qui ne recevait pas l'id ($_GET['identifiant']), requêtes avec concaténation | Correction: if: avec deux-points, $_GET['id'] avec (int), prepare et execute, fetch à la place de fetchObject, test de l'équipement introuvable |
| 14:05 | 5 | inc/header.php et inc/footer.php créés, les 4 pages (index, liste, formulaire, detail) les utilisent avec require ; titre, description et lien actif donnés par les variables $titre, $description et $page | Mes fichiers header.php et footer.php étaient comportaient des erreurs, les pages gardaient leur propre en-tête | correction de contenu des deux fichiers et modification des pages ; header inclus après le traitement du POST dans formulaire.php pour que la redirection marche encore |
| 14:20 | 6 | Expérience A : champ de recherche en GET dans liste.php, requête par concaténation, essais d'injection, puis correction avec une requête préparée. Expérience B : e() retiré dans detail.php, prêt enregistré avec un script dans le nom, puis e() remis | Comprendre pourquoi ' OR '1'='1 renvoie tout | Requête affichée pour voir où se ferment les apostrophes ; test complémentaire avec zzz' OR 1=1 -- |
| 14:41 | 7 | Défi B : recherche de la liste par désignation et par état, combinables, avec une requête préparée ; tests des combinaisons et de valeurs modifiées dans l'URL ; 2 captures | Construire une requête dont les filtres sont facultatifs sans revenir à la concaténation | Tableaux $conditions (morceaux de SQL écrits dans le code) et $parametres (valeurs saisies), assemblés avec implode puis prepare et execute |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première fois, le fichier data/pret.sqlite est créé avec les tables et les données. La deuxième fois, le message est le même (4 équipements) : les DROP TABLE IF EXISTS suppriment les tables avant de les recréer, donc la base repart de zéro au lieu d'avoir des doublons.
>:
> ERRMODE_EXCEPTION fait que PDO lance une exception quand une requête SQL échoue. L'erreur s'affiche avec le fichier et la ligne, au lieu de passer inaperçue.
>
> Le fichier .sqlite n'est pas versionné car on peut le recréer avec php init.php, et il change à chaque utilisation. Seuls schema.sql et init.php sont dans le dépôt.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est une écriture courte de `<?php echo ... ?>`, les deux affichent la valeur dans la page. La version courte est plus pratique dans le HTML.
>
> `(int)` transforme l'id en nombre entier avant de le mettre dans le lien. On est sûr que l'adresse contient seulement un nombre, et pas du texte qui pourrait casser le lien ou la page. Comme c'est forcément un nombre, pas besoin de e().

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après l'enregistrement, on arrive sur liste.php. F5 recharge seulement la liste, aucun nouveau prêt n'est créé.
>
> Sans la redirection, la page resterait celle du POST. F5 renverrait le formulaire une deuxième fois (le navigateur demande de confirmer le renvoi) et un deuxième prêt serait créé.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, 31 lignes étaient identiques dans chacune des 4 pages (en-tête, navigation, pied de page). Seuls le titre, la description et le lien actif changeaient.
>
> Si le fichier n'existe pas, include affiche un avertissement et la page continue, alors que require arrête tout avec une erreur. Pour le header et le footer, require est mieux car la page n'a pas de sens sans eux.
>
> Ce qui est fragile : header.php utilise $titre, $description et $page sans savoir qui les a définies. Si une page oublie une variable ou fait une faute de frappe, rien ne prévient et le titre est faux. Une page peut aussi écraser une variable du header sans le vouloir.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. La requête préparée protège seulement la base de données : la valeur saisie reste du texte et ne peut pas changer la requête SQL. Mais elle ne protège pas l'affichage : dans l'expérience B, le prêt avec le script a été enregistré par une requête préparée, et le script s'exécutait quand même dès que j'ai retiré e().
>
> Les deux ne sont pas interchangeables. La requête préparée sert quand une valeur va dans du SQL, l'échappement HTML sert quand une valeur est affichée dans la page. Il faut les deux.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | 3 messages : nom obligatoire, e-mail invalide, dates obligatoires | Oui |
| E-mail invalide | Message « L'adresse e-mail n'est pas valide », le nom saisi reste dans le champ | Oui |
| Retour antérieur à la sortie | Message « Le retour prévu ne peut pas être avant la date de sortie » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers liste.php, le Raspberry Pi passe de Disponible à Prêté, le prêt apparaît dans la table prets | Oui |
| Actualisation (F5) après enregistrement | La liste se recharge, aucun prêt en double | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | value changée en 2 (ordinateur portable, déjà prêté) : message « Cet équipement n'est pas disponible », rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Raspberry`, un seul résultat (RP-003)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements
  - Explication : l'apostrophe saisie ferme le texte du LIKE, donc la suite est lue comme du code SQL et plus comme du texte. Ici, les 4 résultats viennent surtout de `LIKE '%'` qui accepte tout (`'1'='1%'` est faux à cause du % ajouté). Avec `zzz' OR 1=1 --`, on obtient aussi les 4 équipements, et sans le tri : OR 1=1 est toujours vrai et `--` met la fin de la requête en commentaire. Avec une seule apostrophe `'`, la page plante (erreur 500, `unrecognized token`).
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');` puis `$requete->execute(['q' => '%' . $q . '%']);`
- **Résultat après correction** : `Raspberry` donne toujours RP-003 ; `' OR '1'='1`, `zzz' OR 1=1 --` et `'` donnent « Aucun équipement », sans erreur. La valeur reste du texte cherché dans la désignation.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` dans detail.php
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur
- **Comportement observé dans la page** : le code de la page contient `<script>alert('XSS')</script>` tel quel, et une fenêtre d'alerte « XSS » s'ouvre à chaque ouverture de la fiche de l'équipement
- **Explication** : le nom est envoyé dans la page sans transformation, donc le navigateur le lit comme une vraie balise script et exécute le JavaScript. Tous ceux qui ouvrent la fiche l'exécutent. La base contient bien le texte, la requête préparée n'a rien empêché.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. La page contient `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;`, le texte s'affiche à l'écran et plus rien ne s'exécute.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : schema.sql rempli seule, mais FOREIGN KEY à la place de REFERENCES ; trous de db.php laissés vides ; connect et méthode manquante dans init.php
- **Prompt envoyé** : « Je ne me souviens pas de certaines parties du PDO de PHP. »
- **Réponse retenue** (résumé) : explication de chaque trou : le DSN commence par sqlite, ERRMODE_EXCEPTION pour avoir une exception en cas d'erreur, FETCH_ASSOC pour des tableaux associatifs, exec pour lancer du SQL sans résultat, fetchColumn pour lire une seule valeur, REFERENCES pour la clé étrangère
- **Réponse rejetée ou modifiée**, avec la raison : aucune, j'ai écrit les corrections moi-même
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : lancement de php init.php
- **Apprentissage** (une phrase, avec vos mots) : exec sert à lancer du SQL qui ne renvoie rien, query sert quand on veut lire un résultat.

### Échange n° 2

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** : php init.php lancé, erreur PDO::connect()
- **Prompt envoyé** : message d'erreur collé tel quel
- **Réponse retenue** : il restait connect à la ligne 9 de init.php. En PHP 8.4, PDO::connect() sert à ouvrir une connexion, donc PHP a pris le texte de schema.sql pour une adresse de base
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : php init.php affiche « Base créée : 4 équipements », relancé une deuxième fois avec le même résultat
- **Apprentissage** : lire le nom de la fonction dans le message d'erreur aide à trouver la ligne fautive.

### Échange n° 3

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt** : trous de liste.php complétés seule (query, fetchAll, e, etat)
- **Prompt envoyé** : « J'ai fait la partie 2, est-ce exact ? »
- **Réponse retenue** : les trous étaient justes, mais il manquait la pastille de couleur, le message « Aucun équipement » et les liens de navigation encore en .html
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : php -l liste.php, page ouverte avec php -S localhost:8000
- **Apprentissage** : après avoir renommé les pages en .php, il faut aussi changer tous les liens.

### Échange n° 4

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt** : je ne me souvenais plus de la syntaxe
- **Prompt envoyé** : « Comment écrire des tableaux en PHP ? »
- **Réponse retenue** : tableau simple avec des numéros, tableau associatif avec clé => valeur, lecture avec une variable entre crochets
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : tableau $pastille écrit seule dans liste.php
- **Apprentissage** : $eq est déjà un tableau associatif, c'est pour ça qu'on écrit $eq['etat'].

### Échange n° 5

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt** : condition et boucle écrites seule, erreur « syntax error, unexpected token ")" » ligne 54
- **Prompt envoyé** : « Des erreurs apparaissent pour les balises PHP et la fonction empty »
- **Réponse retenue** : explication des erreurs, puis correction: empty($equipements), syntaxe if: / else: / endif;, ligne de tableau avec colspan à la place du p
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : php -l sans erreur, pastilles affichées, base vidée pour voir « Aucun équipement », puis php init.php pour la recréer
- **Apprentissage** : dans un fichier qui mélange PHP et HTML, on ferme ?> avant chaque morceau de HTML et on utilise endif / endforeach au lieu des accolades.

### Échange n° 6

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt** : requête des équipements disponibles écrite seule, mais avec status au lieu de etat ; plusieurs essais pour le traitement du POST sans y arriver
- **Prompt envoyé** : « J'ai essayé de faire, est-ce que tout est ok ? »
- **Réponse retenue** : relecture (colonne etat, apostrophes pour le texte en SQL, select encore écrit à la main), puis code du traitement : validation, tableau $erreurs, requêtes préparées, transaction, redirection
- **Réponse rejetée ou modifiée** : aucune, code relu bloc par bloc avec les commentaires
- **Vérification effectuée** : php -l, tests du tableau de la section 3, état vérifié dans la liste, base recréée avec php init.php
- **Apprentissage** : une transaction fait que l'INSERT et l'UPDATE réussissent ensemble ou sont annulés ensemble avec rollBack.

### Échange n° 7

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt** : detail.php écrit seule, mais erreur « unexpected token "endif" » ligne 52 et plusieurs points du cahier des charges manquants
- **Prompt envoyé** : « J'ai déjà fait la partie 4, est-ce que tout est ok ? »
- **Réponse retenue** : liste des problèmes et correction : $_GET['id'] au lieu de $_GET['identifiant'], requêtes préparées au lieu de la concaténation, fetch au lieu de fetchObject, message et code 404, condition sur etat au lieu de designation, lien Emprunter avec ?equipement=, e() sur tous les affichages, ORDER BY date_sortie DESC, redirection du formulaire vers detail.php?id=
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : php -l, pages detail.php?id=1, 2, 4, 99 et abc ouvertes, code 404 vérifié, prêt enregistré qui redirige vers la bonne fiche
- **Apprentissage** : fetchObject renvoie un objet et pas un tableau, et un id pris dans l'URL doit passer par une requête préparée.

### Échange n° 8

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt** : fichiers inc/header.php et inc/footer.php créés, mais restés vides ; pages pas encore modifiées
- **Prompt envoyé** : « J'ai fait la partie 5, est-ce correct ? Où se trouve le problème ? »
- **Réponse retenue** : explication de la démarche (variables définies avant le require, lien actif choisi avec une condition)
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : php -l sur toutes les pages, titre et lien actif vérifiés sur chaque page, 404 de detail.php et redirection du formulaire toujours bons, validation HTML sans erreur
- **Apprentissage** : un fichier inclus voit les variables de la page qui l'inclut, et il faut faire la redirection avant d'inclure le header car rien ne doit être affiché avant header('Location').

### Échange n° 9

- **Partie / niveau** : Partie 6 / niveau 2
- **Essai seul avant le prompt** : champ de recherche et requête par concaténation écrits seule dans liste.php
- **Prompt envoyé** : « Je passe à la partie 6, est-ce correct ce que j'ai fait ? »
- **Réponse retenue** : démarche des deux expériences, correction avec une requête préparée, champ de recherche placé au-dessus du tableau, expérience B avec e() retiré puis remis
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : recherches Raspberry, ' OR '1'='1, zzz' OR 1=1 -- et ' avant et après correction ; code HTML de la fiche avec et sans e() ; base recréée avec php init.php
- **Apprentissage** : la requête préparée protège le SQL et e() protège l'affichage, une seule ne suffit pas.

### Échange n° 10

- **Partie / niveau** : Partie 7, défi B / niveau 3
- **Essai seul avant le prompt** : début de recherche avec l'état, mais je ne savais pas comment construire une requête avec des filtres facultatifs 
- **Prompt envoyé** : « J'ai fait celui de B du tp, est-ce correct ce que j'ai fait ? », puis « J'ai fait mais j'ignore comment l'implémenter correctement »
- **Réponse retenue** : démarche (liste des états autorisés, tableaux $conditions et $parametres, implode), puis brouillon écrit  dans liste.php, avec les raisons de chaque choix
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : tests de toutes les combinaisons, valeurs inventées dans l'URL, essai d'injection, validation HTML, 2 captures
- **Apprentissage** : on peut assembler une requête morceau par morceau sans danger si les morceaux viennent du code et que les valeurs saisies passent toujours par execute.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PDO::connect(): Argument #1 ($dsn) must be a valid data source name` (init.php, ligne 9) | J'avais écrit connect au lieu de exec, donc PHP a pris le SQL pour une adresse de connexion | connect remplacé par exec | La connexion se fait une seule fois dans connecter(), ensuite on utilise exec ou query |
| Clé étrangère mal écrite dans schema.sql : `FOREIGN KEY equipements(id)` | Sur la ligne d'une colonne, on n'écrit pas FOREIGN KEY | `REFERENCES equipements(id)` | Retenir : REFERENCES sur la colonne, FOREIGN KEY seulement en fin de table |
| `PHP Parse error: syntax error, unexpected token ")" in liste.php on line 54` | J'avais écrit `$equipements.empty()` : en PHP le point colle deux textes, et empty est une fonction | `empty($equipements)` | En PHP, on passe la variable à la fonction entre parenthèses |
| HTML `<p>` écrit à l'intérieur du bloc `<?php ... ?>`, et `}` affiché comme texte dans la page | Mélange des accolades avec endforeach, HTML non séparé du PHP | Syntaxe `if: / else: / endif;`, `?>` avant le HTML, ligne `<tr><td colspan="4">` | Utiliser la syntaxe alternative dans les fichiers qui mélangent PHP et HTML |
| `SQLSTATE[HY000]: General error: 1 no such column: status` (formulaire.php, ligne 5) | La colonne s'appelle etat dans schema.sql | `WHERE etat = 'Disponible'`, avec des apostrophes pour le texte | Relire schema.sql pour les noms de colonnes |
| `PHP Parse error: syntax error, unexpected token "endif", expecting end of file` (detail.php, ligne 52) | `if (...) ?>` écrit sans les deux-points | `if (...): ?>` et `endif;` | Avec endif, toujours mettre `:` après la condition |
| Repéré à la relecture : la page ne recevait pas l'id | Je lisais `$_GET['identifiant']` alors que le lien envoie `?id=` | `$_GET['id']` | Le nom dans $_GET doit être le même que dans l'URL |
| Repéré à la relecture : `fetchObject()` utilisé avec `$equipement['reference']` | `fetchObject()` renvoie un objet, pas un tableau | `fetch()` | Utiliser fetch avec FETCH_ASSOC pour écrire `$ligne['colonne']` |
| Fichiers inc/header.php et inc/footer.php vides (0 octet) | Contenu jamais écrit ou pas enregistré | Contenu ajouté, puis require dans chaque page | Enregistrer (Ctrl + S) et vérifier la page dans le navigateur |
| `SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference"` (liste.php, recherche `'`) | Version volontairement vulnérable : l'apostrophe saisie casse la requête concaténée | Requête préparée avec `:q` | Ne jamais coller une valeur saisie dans le SQL |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, recherche complète (désignation et état, combinables)
- **Démarche suivie** :
  - Ajout d'une liste déroulante « État » à côté du champ de recherche, avec une option « Tous les états ». Les options viennent du tableau $pastille, et l'état choisi reste sélectionné après la recherche.
  - L'état reçu dans l'URL est accepté seulement s'il fait partie des clés de $pastille (array_key_exists). Sinon il est ignoré. Choix : on n'accepte que les valeurs prévues, et la liste des états n'est écrite qu'à un seul endroit.
  - La requête est construite avec deux tableaux : $conditions reçoit les morceaux de SQL (`designation LIKE :q`, `etat = :etat`), $parametres reçoit les valeurs saisies. Chaque filtre n'est ajouté que s'il n'est pas vide. Choix : une requête fixe ne peut pas gérer les 4 cas (aucun filtre, l'un, l'autre, les deux).
  - Assemblage : `SELECT * FROM equipements`, puis `WHERE` et les conditions reliées par `AND` avec implode, puis `ORDER BY reference`, et enfin prepare et execute. Choix : c'est sûr car les morceaux de SQL sont écrits dans le code, ce que tape l'utilisateur va seulement dans $parametres. C'est l'inverse de la concaténation de la partie 6.
  - Recherche en GET : elle ne modifie rien dans la base, et l'adresse peut être gardée ou partagée.
- **Résultat** (captures dans `journal/seance-02/captures/`) : defi-b-recherche.png (Vidéo + Disponible : VP-001 seulement), defi-b-etat.png (Disponible : RP-003 et VP-001). Tests :

  | Désignation | État | Résultat |
  |---|---|---|
  | (vide) | (vide) | les 4 équipements |
  | o | (vide) | PC-014, VP-001 |
  | (vide) | Disponible | RP-003, VP-001 |
  | Vidéo | Disponible | VP-001 |
  | Vidéo | Prêté | Aucun équipement |
  | `' OR 1=1 --` | (vide) | Aucun équipement |
  | (vide) | `xxx` ou `' OR 1=1 --` écrit dans l'URL | les 4 équipements, l'état est ignoré |

- **Limites constatées** : les caractères % et _ tapés dans la recherche gardent leur sens spécial dans LIKE (par exemple « _ » trouve tout). La recherche ne porte que sur la désignation, pas sur la référence. Avec beaucoup d'équipements, il faudrait une pagination (défi C).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET met les données dans l'adresse, on s'en sert pour lire ou chercher : la recherche de liste.php (liste.php?q=...) et detail.php?id=1.
>
> POST envoie les données dans la requête, pas dans l'adresse. On s'en sert pour créer ou modifier : l'enregistrement d'un prêt dans formulaire.php.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec la concaténation, ce que tape l'utilisateur devient une partie du SQL, il peut changer la requête (injection SQL, comme avec ' OR 1=1 --). Avec une requête préparée, la valeur est envoyée à part et reste du texte.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il transforme les caractères comme < > et les guillemets pour qu'ils s'affichent comme du texte. Ça évite la faille XSS : un script enregistré dans un nom ne s'exécute pas dans la page.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que F5 ne renvoie pas le formulaire. Sans redirection, le prêt serait enregistré une deuxième fois.

**5. Différence entre `include` et `require`**

> Si le fichier n'existe pas, include donne juste un avertissement et la page continue, require arrête la page avec une erreur.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Chaque page mélange tout : les requêtes SQL, la validation et le HTML dans le même fichier, c'est long à lire.
>
> Le même code est répété dans plusieurs pages, par exemple le tableau $pastille dans liste.php et detail.php, et les requêtes sur les équipements.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre requête préparée et échappement : l'une protège le SQL, l'autre l'affichage, il faut les deux.
- **Une notion encore floue** : les transactions, surtout le rollBack et le throw dans le catch.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-02/formulaire.php, ligne 69 : `throw $ex;` après le rollBack.
- **Part du travail assistée par l'IA** (estimation en %) : 60 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le tableau $pastille est copié dans liste.php et detail.php.
  2. Chaque page fait ses propres requêtes SQL au milieu du HTML, il n'y a pas d'endroit unique pour lire les équipements et les prêts.
  3. Les valeurs « Disponible », « Prêté » et « En panne » sont écrites à la main à plusieurs endroits (schema.sql, formulaire.php, detail.php, liste.php).
- **Question à poser en début de séance 3** : comment séparer le code SQL du HTML pour ne plus répéter les mêmes requêtes dans chaque page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | [x] | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | [x] | ☐ |
| Requêtes préparées | ☐ | ☐ | [x] | ☐ |
| Traitement d'un formulaire POST | ☐ | [x] | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
