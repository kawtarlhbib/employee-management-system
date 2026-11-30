# Employee Management System

## Description du projet

**Employee Management System** est une application web de gestion des employés développée dans le cadre d'un projet informatique.

L'application permet de centraliser plusieurs opérations liées à la gestion des employés, notamment le suivi des présences, la gestion des tâches, les demandes de congé et le suivi des performances.

Elle propose deux espaces principaux : un espace Responsable et un espace Employé.

## Fonctionnalités principales

### Espace Responsable

- Consultation du tableau de bord.
- Consultation et gestion des utilisateurs.
- Ajout, modification et suppression des utilisateurs.
- Consultation des informations des employés.
- Consultation et traitement des demandes de congé.
- Suivi des informations liées aux employés.

### Espace Employé

- Accès au tableau de bord personnel.
- Consultation des informations de présence.
- Consultation des tâches attribuées.
- Suivi des performances.
- Consultation des informations liées aux congés.

### Gestion et suivi

- Gestion des présences et des retards.
- Gestion des tâches et de leurs échéances.
- Gestion des demandes de congé.
- Calcul des indicateurs de performance.
- Consultation des données de prédiction des risques.

## Technologies utilisées

| Partie                         | Technologies          |
| ------------------------------ | --------------------- |
| Frontend                       | HTML, CSS, JavaScript |
| Backend                        | PHP                   |
| Base de données                | MySQL                 |
| Connexion à la base de données | PDO                   |
| Environnement local            | XAMPP                 |

## Architecture du projet

Le projet est organisé en deux parties principales :

```text
employee_management_system/
│
├── frontend _employee-analyse/
│   ├── API/
│   ├── config/
│   ├── frontend/
│   ├── pages/
│   └── service/
│
├── backend_employee_analyse/
│   ├── connecte/
│   ├── controller/
│   ├── model/
│   └── index.php
│
├── .gitignore
└── README.md
```

## Installation et configuration

### 1. Prérequis

- PHP
- MySQL
- Apache
- XAMPP
- Un navigateur web moderne

### 2. Installation du projet

1. Télécharger ou cloner le dépôt GitHub.
2. Placer le dossier `employee_management_system` dans le répertoire `htdocs` de XAMPP.
3. Démarrer Apache et MySQL depuis XAMPP.

### 3. Configuration de la base de données

1. Ouvrir phpMyAdmin.
2. Créer une base de données nommée `employee_analyse_systeme`.
3. Importer le fichier `database.sql`.

### 4. Configuration de la connexion

Vérifier les paramètres de connexion à la base de données dans :

`backend_employee_analyse/connecte/connecte.php`

Vérifier également l'URL du Backend dans :

`frontend _employee-analyse/config/config.js`

### 5. Lancement de l'application

Ouvrir la page de connexion depuis le navigateur :

```text
http://localhost/employee_management_system/frontend%20_employee-analyse/frontend/login.html
```

## Structure Backend

Le Backend suit une organisation basée sur les composants suivants :

- **Model :** gestion des opérations liées aux données et à la base de données.
- **Controller :** traitement des requêtes et gestion de la logique applicative.
- **Index.php :** point d'entrée de l'API et gestion du routage.
- **Connecte :** configuration de la connexion à la base de données.

## Auteur

Projet réalisé dans le cadre d'un projet de développement informatique.

---

*Ce projet est destiné à un environnement de démonstration et de développement local.*
