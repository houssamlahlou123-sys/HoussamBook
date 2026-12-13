# 📘 HoussamBook — Plateforme Sociale Full-Stack (Laravel 13)

**HoussamBook** est une application web sociale moderne inspirée de Facebook, développée avec **Laravel 13**, **MySQL** et **Bootstrap 5**. Elle permet aux utilisateurs de partager du contenu, d'interagir en temps réel avec la communauté et de gérer leur profil en toute sécurité, tout en offrant un espace d'administration complet pour la modération.

---

## 🎯 Objectifs du Projet

- **Concevoir une architecture MVC robuste et sécurisée** respectant les bonnes pratiques de Laravel 13 (Form Requests, Middlewares personnalisés, Guards, Eloquent ORM).
- **Offrir une authentification hybride et sécurisée** combinant l'inscription classique, la connexion rapide via **Google OAuth 2.0 (Socialite)** et la récupération de mot de passe par **code OTP par e-mail (Gmail SMTP)**.
- **Développer des interactions sociales complètes** : publication de textes et d'images, système de *Likes*, commentaires, et sauvegarde de publications (*Saved Posts*).
- **Implémenter un contrôle d'accès basé sur les rôles (RBAC)** distinguant les utilisateurs standards (`User`) des administrateurs (`Admin`) disposant d'un accès CRUD complet sur les données.

---

## ✨ Fonctionnalités Principales

### 👤 Espace Utilisateur (`User`)
- **Authentification & Sécurité :** Inscription, connexion, déconnexion, et connexion en un clic via **Google OAuth**.
- **Récupération de mot de passe (OTP) :** Envoi d'un code de vérification à 6 chiffres à durée limitée via **SMTP**.
- **Fil d'actualité & Publications :** Création, modification et suppression de posts (texte et/ou image).
- **Interactions sociales :** Liker/unliker des publications, commenter, et enregistrer des posts favoris (*Saved Posts*).
- **Gestion du profil :** Mise à jour des informations personnelles, de la biographie, de la photo de profil (Avatar) et du mot de passe.

### 🛡️ Espace Administrateur (`Admin`)
- **Tableau de bord & Modération :** Accès complet (**CRUD**) à l'ensemble des données de la plateforme (utilisateurs, publications, commentaires).
- **Gestion des rôles et sécurité :** Protection des routes sensibles via des Middlewares dédiés.

---

## 🛠️ Stack Technique

| Catégorie | Technologies utilisées |
| :--- | :--- |
| **Back-End** | PHP 8.4, Laravel 13, Eloquent ORM |
| **Front-End** | Blade Templates, HTML5, CSS3, Bootstrap 5.3, JavaScript |
| **Base de Données** | MySQL 8.0 (Relations avec contraintes `ON DELETE CASCADE`) |
| **Authentification & APIs** | Laravel Socialite (Google OAuth 2.0), Laravel Mailables (Gmail SMTP / TLS) |
| **Outils & Déploiement** | Git, GitHub, Composer, Vite |

---

## 🏗️ Architecture Technique (MVC)

Le schéma ci-dessous illustre le cycle de vie d'une requête HTTP au sein de **HoussamBook**, depuis le navigateur jusqu'à la base de données et aux services externes :

![Architecture Technique HoussamBook](docs/architecture.png)

## 🗄️ Conception de la Base de Données (ERD)

![Architecture Technique HoussamBook](docs/architectureDB.png)


🚀 Installation et Lancement en Local
