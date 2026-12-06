# Plateforme de gestion des interventions

Application web de gestion et de suivi des interventions techniques. Elle permet de centraliser les demandes, de suivre leur avancement, d'affecter les interventions aux techniciens et de contrôler les délais de réalisation.

## Présentation du projet

Cette plateforme a été développée avec Laravel. Elle propose un espace de gestion pour les administrateurs, les techniciens et les utilisateurs, avec des fonctionnalités adaptées aux responsabilités de chaque profil.

## Fonctionnalités principales

### Gestion des interventions

- Création, consultation, modification et suppression des interventions selon les autorisations.
- Génération et gestion des références des interventions.
- Définition du titre, de la description et du niveau de priorité.
- Suivi du statut : en attente, en cours, terminée ou annulée.
- Définition d'une date d'intervention et d'une date limite.
- Affectation des interventions aux techniciens.

### Gestion des utilisateurs

- Gestion des comptes utilisateurs.
- Attribution des rôles : Administrateur, Technicien et Utilisateur.
- Gestion des permissions.
- Activation et désactivation des comptes.

### Suivi et traçabilité

- Historique des changements de statut.
- Identification de l'utilisateur ayant effectué une action.
- Notifications lors de certains événements, notamment la création et l'affectation d'interventions.
- Détection des interventions en retard.

### Tableau de bord

- Statistiques sur les interventions.
- Graphiques de suivi.
- Indicateurs par statut et par priorité.
- Affichage des données selon le rôle et les responsabilités de l'utilisateur.

### Sécurité

- Authentification des utilisateurs.
- Contrôle des accès par rôles et permissions.
- Politiques d'autorisation Laravel.
- Restriction de l'accès aux interventions selon le profil.
- Protection des opérations sensibles.

## Technologies utilisées

| Technologie    | Utilisation                    |
| -------------- | ------------------------------ |
| PHP 8.5        | Langage backend                |
| Laravel 13     | Framework backend              |
| Filament 5     | Interface d'administration     |
| Livewire 4     | Interfaces interactives        |
| Tailwind CSS 4 | Mise en forme                  |
| MariaDB 11.8   | Base de données                |
| DDEV           | Environnement de développement |
| Docker         | Conteneurisation               |
| Git et GitHub  | Gestion de versions            |

## Installation et configuration

### Prérequis

- Git
- Docker
- DDEV
- Un terminal Linux, macOS ou Windows compatible

### 1. Récupérer le projet

```bash
git clone <URL_DU_DEPOT_GITHUB>
cd laravel-intervention
```

### 2. Démarrer l'environnement DDEV

```bash
ddev start
```

### 3. Installer les dépendances PHP

```bash
ddev composer install
```

### 4. Configurer la clé de l'application

```bash
ddev artisan key:generate
```

### 5. Exécuter les migrations

```bash
ddev artisan migrate
```

### 6. Installer les dépendances frontend

```bash
ddev npm install
ddev npm run build
```

### 7. Accéder à l'application

L'application est accessible à l'adresse :

**https://laravel-intervention.ddev.site**

L'interface d'administration Filament est accessible à :

**https://laravel-intervention.ddev.site/admin**

Un compte utilisateur disposant des autorisations nécessaires est requis pour accéder à l'administration.

## Commandes utiles

Démarrer le projet :

```bash
ddev start
```

Arrêter le projet :

```bash
ddev stop
```

Afficher les informations de l'environnement :

```bash
ddev describe
```

Exécuter les tests :

```bash
ddev artisan test
```

Vérifier les migrations :

```bash
ddev artisan migrate:status
```

Afficher les routes :

```bash
ddev artisan route:list
```

Accéder au conteneur :

```bash
ddev ssh
```

## Tests

Les tests automatisés peuvent être exécutés avec :

```bash
ddev artisan test
```

## Organisation des rôles

- **Administrateur :** gestion globale des utilisateurs et des interventions, affectation des techniciens et supervision.
- **Technicien :** consultation et suivi des interventions qui lui sont affectées.
- **Utilisateur :** création et suivi de ses propres interventions, selon les permissions accordées.

## Auteur

**KOUDOUGOU Placide**

Étudiant en Technologie de Génie Informatique.

Projet réalisé dans le cadre de la pratique et du perfectionnement en développement d'applications web.

## Licence

Ce projet est un travail pédagogique et de développement. Les conditions de réutilisation et de distribution doivent être définies par son auteur.
