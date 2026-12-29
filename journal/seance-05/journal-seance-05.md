# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003255 |
| **Nom et prénom** | ANDRIANIAINA Fanjatiana Anita |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/fanjatiana-anita/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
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
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la version exacte de chaque bibliothèque installée, ici flightphp/core v3.19.6, avec sa source. On le versionne pour que tout le monde installe exactement les mêmes versions.
>
> composer install installe les versions écrites dans composer.lock. composer update cherche les dernières versions permises par composer.json (ici ^3.19), les installe et réécrit composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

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

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| vendor/ et data/pret.sqlite listés dans git status | Dans .gitignore, les règles étaient collées sur une seule ligne : `data/*.sqlitedata/*.sqlite`. | Une règle par ligne : `data/*.sqlite` puis `vendor/`. | Après un changement du .gitignore, regarder git status avant git add. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
