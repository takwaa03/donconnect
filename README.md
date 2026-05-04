# 🎁 DonConnect - Plateforme Communautaire de Dons

## Stack Technique
- **Backend** : Laravel 10 (PHP 8.1+)
- **Base de données** : MySQL 8
- **Cartes** : Leaflet.js + OpenStreetMap
- **Frontend** : Bootstrap 5 + Chart.js

---

## 🚀 Installation

### 1. Prérequis
```
PHP >= 8.1 | Composer | MySQL 8
```

### 2. Installer les dépendances
```bash
cd donconnect
composer install
```

### 3. Configuration
```bash
cp .env.example .env
php artisan key:generate
```
Modifier `.env` : `DB_DATABASE=donconnect`, `DB_USERNAME=root`, `DB_PASSWORD=...`

### 4. Base de données
```sql
CREATE DATABASE donconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
🌐 http://localhost:8000

---

## 🔑 Comptes de Démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | admin@donconnect.com | password |
| **Étudiant** | etudiant@donconnect.com | password |
| **Étudiant 2** | sarra@donconnect.com | password |

---

## ✨ Fonctionnalités

### 👨‍💼 Admin
- Dashboard avec statistiques complètes (dons, users, avis, note moyenne)
- Gérer utilisateurs : activer / désactiver / supprimer
- Valider ou rejeter les dons
- Répondre aux réclamations
- **Gérer les avis** : voir tous les reviews, masquer/afficher, supprimer
- Statistiques graphiques : catégories, mois, rôles, réservations, **distribution des notes**

### 🎓 Étudiant
- Publier / modifier / supprimer des dons
- **Mode anonyme** : publier un don sans révéler son identité (toggle switch)
- Sélectionner la localisation sur la carte Leaflet
- Gérer les réservations reçues : accepter / refuser
- **Historique des réservations** : voir toutes ses réservations avec statuts
- **Laisser un avis** (rating 1-5 + commentaire) sur les dons réservés
- Faire des réclamations
- Modifier son profil

### 🌍 Visiteur
- Parcourir les dons disponibles
- Voir les avis et la note du donateur sur la page d'un don
- Carte interactive Leaflet
- S'inscrire

---

## 🗂 Nouvelles tables
- `reviews` : rating (1-5), commentaire, is_visible, don_id, user_id, reviewed_user_id
- Colonne `is_anonymous` ajoutée sur la table `dons`

## ⚙️ Commandes utiles
```bash
php artisan migrate:fresh --seed   # Réinitialiser
php artisan cache:clear            # Vider le cache
php artisan serve                  # Lancer
```
