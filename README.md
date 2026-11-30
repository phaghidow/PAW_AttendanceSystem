# PAW Attendance System

[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![jQuery](https://img.shields.io/badge/jQuery-3.7-0769AD?logo=jquery&logoColor=white)](https://jquery.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Application web de gestion des presences, de sessions de cours, de justifications et de statistiques. Le projet propose des interfaces adaptees aux trois roles: **administrateur, professeur et etudiant**.

Ce depot contient egalement les exercices des tutoriels PAW et un parcours final consolide sur la branche `main`.

## Apercu du projet

<p align="center">
  <img src="docs/screenshots/welcome.png" alt="Apercu de PAW Attendance System: fonctionnalites, roles et acces de demonstration" width="100%">
</p>

<p align="center"><em>Une vue d'ensemble des fonctionnalites et des espaces administrateur, professeur et etudiant.</em></p>

## Fonctionnalites

- Authentification par email et mot de passe avec gestion des roles.
- Creation et gestion des sessions de presence.
- Marquage present, absent ou retard.
- Suivi des cours, groupes et historiques d'absence.
- Soumission, consultation et validation des justifications.
- Statistiques globales et rapports par cours ou groupe.
- Import/export Excel de listes d'etudiants.
- Interface responsive pour ordinateur, tablette et mobile.
- Jeu de donnees academiques fictives et realistes pour demonstration.

## Pile technique

- **Frontend:** HTML5, CSS3, JavaScript, jQuery
- **Backend:** PHP 8
- **Base de donnees:** MySQL / MariaDB
- **Imports Excel:** PhpSpreadsheet
- **Serveur local:** WAMP ou PHP CLI

## Structure du projet

```text
PAW_AttendanceSystem/
|-- backend/               Endpoints PHP, connexion DB et logique metier
|-- frontend/              Interfaces administrateur, professeur et etudiant
|-- database/setup.sql     Schema et donnees de demonstration
|-- docs/screenshots/      Captures du portfolio
|-- scripts/               Outils de demonstration et de capture
|-- Tutoriel01/            Exercices du tutoriel 1
|-- Tutoriel02/            Exercices du tutoriel 2
|-- Tutoriel03/            Exercices du tutoriel 3
|-- LesTDs                 Branche preservee pour les travaux diriges
`-- vendor/                Dependances Composer
```

## Installation

### 1. Prerequis

- PHP 8.2 avec les extensions `pdo_mysql` et `mysqli`
- MySQL 8 ou MariaDB 11
- Composer
- Git

### 2. Installer les dependances

```powershell
composer install
```

### 3. Initialiser la base

```powershell
Get-Content .\database\setup.sql | mysql -u root -p
```

Le script recree la base `attendance_system`, ses tables et les donnees de demonstration. **Il supprime les tables et donnees existantes de cette base.**

### 4. Configuration de la connexion

Les parametres par defaut sont definis dans [backend/db_connect.php](backend/db_connect.php):

```php
$host = 'localhost';
$db = 'attendance_system';
$user = 'root';
$pass = '';
```

Adaptez ces valeurs si votre installation utilise un autre utilisateur ou mot de passe.

### 5. Lancer l'application

```powershell
php -S 127.0.0.1:8080 -t .
```

Ouvrez ensuite:

- [Accueil](http://127.0.0.1:8080/frontend/welcome.html)
- [Connexion](http://127.0.0.1:8080/frontend/login.html)

## Comptes de demonstration

Mot de passe commun: `password`

| Role | Email |
|---|---|
| Administrateur | `admin@univ-alger.dz` |
| Professeur | `karim.haddad@univ-alger.dz` |
| Etudiant | `amine.boudiaf@etu.univ-alger.dz` |

Les donnees sont fictives et creees pour une utilisation academique. Elles ne representent pas des personnes reelles.

## Captures de portfolio

Cette image d'accueil sert d'accroche au projet. Les captures des tableaux de bord seront ajoutees au README lorsque chaque interface sera suffisamment finalisee. Pour regenerer l'image principale lorsque le serveur local tourne:

```powershell
python -m pip install playwright
python -m playwright install chromium
python scripts/capture_showcase.py
```

## Organisation Git

- `main`: branche principale contenant le projet final et les tutoriels.
- `LesTDs`: branche preservee pour les travaux diriges.
- `projet-final`: branche historique retiree apres fusion.

## Licence

Ce projet est distribue sous licence [MIT](LICENSE), adaptee a un usage academique ouvert. Vous pouvez reutiliser, modifier et partager le code en conservant l'avis de licence.

## Auteur

Projet realise dans le cadre du module PAW — L3 ISIL.
