## 📖 Présentation

**Compagnon Billard** est une application destinée au **Billiard Club 63** afin de faciliter la gestion du club et l'utilisation de ses ressources par les adhérents.

Le projet est composé de plusieurs applications complémentaires :

- une **application web** destinée principalement aux membres du bureau
- une **application mobile Android** destinée principalement aux adhérents

Ce dépôt contient l'application web du projet Compagnon Billard.

La fonctionnalité principale de l'application est la gestion des salles et la réservation des tables de billard.

---

## 🔗 Liens utiles

| Ressource | Lien |
|---|---|
| 🌐 Application web | [Accéder à l'application](https://codefirst.iut.uca.fr/kubernetes/iut-inf63-projets-etudiants-compagnon-billard/compagnon-billard/) |
| 📜 Conteneur | [Voir le conteneur](https://codefirst.iut.uca.fr/developer-portal/namespaces/iut-inf63-projets-etudiants-compagnon-billard) |
| 🔍 SonarQube | [Analyser le code](https://codefirst.iut.uca.fr/sonarqube/dashboard?id=compagnon-billard&codeScope=overall) |
| 📚 Wiki | [Consulter le wiki](https://codefirst.iut.uca.fr/gitlab/IUT_INF63/projets-etudiants/compagnon_billard/application-web/-/wikis) |

---

## 🎯 Objectifs de l'application web

L'application web a pour objectifs de fournir aux membres du bureau une interface permettant de :

- gérer les membres et leurs adhésions
- gérer les salles et les tables de billard
- consulter l'état des tables
- gérer les réservations
- consulter et gérer le calendrier et le planning
- gérer le matériel du club
- traiter les signalements de problèmes
- gérer les événements et les assemblées générales
- organiser de petits tournois
- gérer les notifications
- administrer les rôles et les droits des utilisateurs

L'application web constitue ainsi un outil central pour la **gestion administrative et opérationnelle du Billiard Club 63**.

---

## ⚙️ Fonctionnalités

Les principales fonctionnalités prévues pour l'application web sont :

### 👥 Gestion des membres

- Consultation des membres
- Gestion des informations des adhérents
- Gestion des adhésions
- Gestion des rôles et des droits

### 🎱 Gestion des salles et des tables

- Gestion des différentes salles
- Gestion des tables de billard
- Visualisation de l'état des tables
- Suivi de la disponibilité des tables

### 📅 Gestion des réservations

- Consultation des réservations
- Création de réservations
- Modification et annulation de réservations
- Visualisation du planning
- Gestion des disponibilités

### 🧰 Gestion du matériel

- Inventaire du matériel
- Suivi de l'état du matériel
- Gestion des équipements du club

### 🚨 Signalement de problèmes

- Création de signalements
- Consultation des problèmes signalés
- Suivi de leur résolution

### 🎉 Événements et tournois

- Gestion des événements du club
- Organisation des assemblées générales
- Organisation de petits tournois
- Gestion des participants

### 🔔 Notifications

- Gestion des notifications
- Information des utilisateurs concernant les événements, réservations ou problèmes

---

## 📁 Organisation du projet

Ce dépôt contient le code source de l'**application web Compagnon Billard**.

L'organisation du projet a pour objectif de séparer les différents éléments de l'application afin de faciliter :

- le développement
- la maintenance
- les tests
- l'évolution des fonctionnalités
- le travail collaboratif entre les membres de l'équipe

---

## 🚀 Installation et lancement

### Prérequis

- **PHP 8.1** ou plus
- **Composer 2**
- **Node.js 20** ou plus
- **PostgreSQL**

### Installation

Cloner le dépôt puis installer les dépendances du projet :

```bash
git clone git@codefirst.iut.uca.fr:IUT_INF63/projets-etudiants/compagnon_billard/application-web.git
cd application-web
composer install
npm ci
```

Après l'ajout ou le déplacement d'une classe, régénérer l'autoloader avec `composer dump-autoload`.

### Feuille de style

Le style est écrit avec **Tailwind CSS**. La source est `assets/css/app.css` (thème, couleurs, polices et classes communes) ; Tailwind y ajoute les classes utilisées dans `views/` et génère `public/css/app.css`, chargé par toutes les vues.

```bash
npm run build:css   # génère public/css/app.css
npm run watch:css   # régénère le fichier à chaque modification d'une vue ou de app.css
```

Pendant le développement, on peut laisser `npm run watch:css` tourner pour que les nouvelles classes ajoutées dans les vues soient prises en compte.

### Configuration

Créer un fichier `.env` à la racine du projet :

```ini
DB_HOST=localhost
DB_PORT=5432
DB_NAME=compagnon_billard
DB_USER=<UTILISATEUR>
DB_PASSWORD=<MOT_DE_PASSE>
```

### Base de données

Créer la base puis exécuter le script du schéma :

```bash
createdb -U <UTILISATEUR> compagnon_billard
psql -U <UTILISATEUR> -d compagnon_billard -f schema.sql
```

L'inscription n'étant pas encore disponible, le premier compte administrateur se crée à la main. Générer le hash du mot de passe :

```bash
php -r "echo password_hash('<MOT_DE_PASSE>', PASSWORD_DEFAULT), PHP_EOL;"
```

Puis l'insérer en base :

```sql
INSERT INTO account (first_name, last_name, email, password_hash, is_admin)
VALUES ('<PRENOM>', '<NOM>', '<EMAIL>', '<HASH>', TRUE);
```

### Lancement

Seul le dossier `public/` doit être servi :

```bash
php -S localhost:8000 -t public
```

L'application est alors accessible sur [http://localhost:8000](http://localhost:8000).

### Lancement avec Docker

```bash
docker build -t compagnon-billard .
docker run --rm -p 8080:80 --env-file .env compagnon-billard
```

L'application est alors accessible sur [http://localhost:8080](http://localhost:8080).

---

## 👥 Équipe

Le projet est réalisé par :

- Alexis PAVION
- Anis YOUNES
- Axel DE GOUYON
- Clément RICHARD
- Houari BEY
- Maxime GALLI
- Robin WERNER
- Victor GARBUGLI

---

## 🤝 Client

Le client du projet est **Laurent PROVOT** et représente **Billiard Club 63**.
