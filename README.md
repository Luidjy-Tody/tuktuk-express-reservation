# TukTuk Express

TukTuk Express est une application web mobile/tablette de réservation de tuk-tuk.  
Le projet a été réalisé comme une version simple, claire et présentable pour un projet universitaire.

## Objectif du projet

L'objectif est de permettre à un client de réserver un tuk-tuk facilement.  
L'application gère trois types d'utilisateurs :

- Client
- Chauffeur
- Admin

Le client peut se connecter, voir les chauffeurs disponibles et faire une réservation.  
Le chauffeur peut voir les demandes, accepter ou refuser une réservation.  
L'admin peut gérer les utilisateurs et voir toutes les réservations.

## Fonctionnalités principales

### Page d'accueil

La page d'accueil contient :

- une présentation de l'application ;
- un logo TukTuk Express ;
- un bouton de connexion ;
- un bouton de création de compte ;
- un footer ;
- une animation d'ouverture sur le texte de présentation.

Les informations personnelles des chauffeurs ne sont pas visibles publiquement.  
Le client doit se connecter pour voir les chauffeurs disponibles.

## Fonctionnement côté client

Après connexion, le client arrive dans son espace client.

Il peut :

- voir les chauffeurs disponibles ;
- réserver directement un chauffeur précis ;
- créer une nouvelle réservation publique ;
- voir ses réservations ;
- annuler une réservation si elle est encore en attente ;
- supprimer une réservation terminée ou refusée de son historique.

### Réservation directe

Quand le client clique sur le bouton `Réserver` d'un chauffeur précis, la réservation est envoyée uniquement à ce chauffeur.

### Réservation publique

Quand le client clique sur `Nouvelle réservation publique`, la demande est visible par tous les chauffeurs disponibles.

Si un chauffeur refuse une réservation publique, elle disparaît seulement pour ce chauffeur.  
Les autres chauffeurs peuvent encore voir la demande.

Si un chauffeur accepte la réservation, les autres chauffeurs ne peuvent plus la voir.

## Fonctionnement côté chauffeur

Le chauffeur peut :

- modifier son profil ;
- ajouter ou changer sa photo de profil ;
- ajouter ou changer la photo de son tuk-tuk ;
- supprimer ses photos ;
- changer son statut de disponibilité ;
- voir les nouvelles demandes de réservation ;
- accepter ou refuser une réservation ;
- marquer un trajet comme terminé.

Les photos sont ajoutées avec un champ fichier, pas avec une URL.  
Les images sont stockées dans :

```txt
public/assets/uploads/
```

## Fonctionnement côté admin

L'admin peut :

- voir les clients ;
- activer ou désactiver un client ;
- voir les chauffeurs ;
- activer ou désactiver un chauffeur ;
- consulter toutes les réservations.

## Structure du projet

```txt
tuktuk_express/
│
├── public/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── client.php
│   ├── client_public.php
│   ├── chauffeur.php
│   ├── admin.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── images/
│       │   └── logo.png
│       └── uploads/
│
├── app/
│   ├── config/
│   │   └── database.php
│   └── models/
│       ├── User.php
│       ├── Driver.php
│       └── Reservation.php
│
└── database.sql
```

## Base de données

La base de données utilisée est MySQL.

Nom de la base :

```sql
tuktuk_express
```

Tables principales :

- `users`
- `chauffeurs`
- `reservations`
- `reservations_refusees`

### Rôle des tables

#### users

Stocke les utilisateurs de l'application :

- clients ;
- chauffeurs ;
- admin.

#### chauffeurs

Stocke les informations propres aux chauffeurs :

- téléphone ;
- photo de profil ;
- photo du tuk-tuk ;
- disponibilité.

#### reservations

Stocke les réservations :

- client ;
- chauffeur choisi ;
- départ ;
- destination ;
- date ;
- statut.

Le champ `chauffeur_id` peut être `NULL` pour une réservation publique.

#### reservations_refusees

Stocke les refus des chauffeurs pour les réservations publiques.

Cela permet qu'une réservation publique disparaisse seulement pour le chauffeur qui l'a refusée.

## Statuts des réservations

Une réservation peut avoir plusieurs statuts :

- `en attente`
- `acceptée`
- `refusée`
- `terminée`

## Installation avec XAMPP

### 1. Copier le projet

Copier le dossier du projet dans :

```txt
C:\xampp\htdocs\tuktuk_express
```

### 2. Lancer XAMPP

Démarrer :

- Apache
- MySQL

### 3. Importer la base de données

Ouvrir phpMyAdmin :

```txt
http://localhost/phpmyadmin
```

Importer le fichier :

```txt
database.sql
```

### 4. Lancer l'application

Ouvrir dans le navigateur :

```txt
http://localhost/tuktuk_express/public/
```

## Comptes de test

### Admin

```txt
Email : admin@example.com
Mot de passe : 123456
```

### Chauffeur

```txt
Email : ahmed@tuktuk.com
Mot de passe : 123456
```

### Client

```txt
Email : sarah@example.com
Mot de passe : 123456
```

## Technologies utilisées

- PHP
- MySQL
- HTML
- CSS
- JavaScript non obligatoire
- XAMPP
- phpMyAdmin

## Sécurité

Le projet utilise une structure simple avec :

- sessions PHP ;
- contrôle des rôles ;
- requêtes préparées PDO ;
- validation simple des formulaires ;
- séparation des fichiers avec une structure proche MVC.

Remarque : pour faciliter les tests pendant le projet, les mots de passe de démonstration peuvent être en texte simple.  
Dans une vraie application, il faut utiliser `password_hash()` et `password_verify()`.

## Résumé du fonctionnement

1. Le visiteur arrive sur la page d'accueil.
2. Il se connecte ou crée un compte.
3. S'il est client, il peut voir les chauffeurs disponibles.
4. Il peut réserver un chauffeur précis ou créer une réservation publique.
5. Le chauffeur voit les demandes.
6. Le chauffeur accepte ou refuse.
7. Le client voit le changement de statut.
8. L'admin peut gérer les utilisateurs et consulter les réservations.

## Auteur

Projet universitaire réalisé par Luidjy TODY.
