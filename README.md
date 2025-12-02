## 📝 Description du projet

**Laravel Pages** est une application web simple créée avec Laravel pour démontrer les concepts fondamentaux du framework :
- Routes et contrôleurs
- Vues Blade et layouts
- Intégration de Bootstrap
- Gestion de version avec Git

L'application comprend deux pages principales :
- **Accueil** : Page de bienvenue avec présentation du projet
- **À propos** : Informations sur le projet et les technologies utilisées

---

## 🛠️ Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** >= 8.1
- **Composer** (gestionnaire de dépendances PHP)
- **Laravel** 10.x
- **Git** (pour la gestion de version)
- **Un serveur local** (Laragon, XAMPP, ou équivalent)

### Vérifier les versions installées

```bash
php -v
composer -v
git --version
```

---

## 📦 Installation

### 1. Cloner le projet

```bash
git clone https://github.com/VOTRE-USERNAME/laravel-pages.git
cd laravel-pages
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer l'environnement

Copiez le fichier `.env.example` vers `.env` :

```bash
cp .env.example .env
```

### 4. Générer la clé d'application

```bash
php artisan key:generate
```

### 5. Configuration 

Ouvrez le fichier `.env` et vérifiez/modifiez ces paramètres :

```env
APP_NAME="Laravel Pages"
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
```

---

## 🚀 Lancer l'application

### Démarrer le serveur de développement

```bash
php artisan serve
```

L'application sera accessible à l'adresse : **http://127.0.0.1:8000**

---


## 🌿 Branches Git

Le projet utilise plusieurs branches pour organiser le développement :

- `main` : Branche principale stable
- `feature/accueil` : Développement de la page d'accueil
- `feature/a-propos` : Développement de la page À propos



##  Technologies utilisées

- **Laravel 10** - Framework PHP
- **Bootstrap 5.3** - Framework CSS (via CDN)
- **Blade** - Moteur de templates Laravel
- **PHP 8.1+** - Langage de programmation
- **Composer** - Gestionnaire de dépendances

---

## 📸 Captures d'écran

### Page d'accueil
![Page d'accueil](captures/accueil.png)

### Page À propos
![Page À propos](captures/apropos.png)

### Initialisation
![Terminal](captures/initialisation.png)

### Terminal - Serveur Laravel
![Terminal](captures/terminal.png)