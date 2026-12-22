# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003255|
| **Système** (Windows, macOS, Linux et version) | Linux Ubuntu 24.04 |
| **Méthode d'installation** | apt avec le dépôt ppa:ondrej/php, PHP 8.4 choisi par défaut avec `update-alternatives` |
| **Durée de l'installation** | 20 minutes |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.4.28 (cli) (built: Nov 19 2026 20:03:32) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.4.28, Copyright (c) Zend Technologies
    with Zend OPcache v8.4.28, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.4.28 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :