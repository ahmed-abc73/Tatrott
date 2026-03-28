# Tatrott — Site e-commerce de trottinettes électriques

Site web complet de vente de trottinettes électriques développé en PHP/MySQL avec intégration du paiement Stripe.

---

## Fonctionnalités

- **Catalogue** — affichage des trottinettes avec photo, prix et stock en temps réel
- **Compte client** — inscription, connexion, déconnexion
- **Panier** — ajout d'articles, vérification du stock, calcul du total
- **Paiement** — intégration Stripe Checkout (mode test)
- **Historique des commandes** — suivi du statut d'envoi par client
- **Chat en direct** — messagerie entre clients connectés avec filtre anti-insultes (TF-IDF)

---

## Stack technique

| Couche | Technologie |
|---|---|
| Backend | PHP 8.3 |
| Base de données | MySQL 5.7 |
| Paiement | Stripe PHP SDK v19 |
| Frontend | HTML/CSS + jQuery 3.6 |
| Serveur local | MAMP (Apache + MySQL port 8889) |

---

## Structure de la base de données

```
articles    — catalogue (id_art, nom, quantite, prix, url_photo, description)
client      — comptes clients (id_client, nom, prenom, adresse, mail, mdp)
commandes   — historique des achats (id_commande, id_art, id_client, quantite, envoi)
messages    — chat en temps réel (id, user_id, user_name, content, created_at)
```

---

## Installation

### Prérequis

- MAMP / XAMPP / Laragon
- PHP >= 8.0
- Composer
- Un compte Stripe (mode test suffisant)

### Étapes

**1. Cloner le projet**
```bash
git clone https://github.com/ahmed-abc73/Tatrott.git
cd Tatrott
```

**2. Installer les dépendances**
```bash
composer install
```

**3. Configurer l'environnement**
```bash
cp .env.example .env
```
Puis remplir `.env` avec vos valeurs :
```
DB_HOST=localhost
DB_PORT=8889
DB_NAME=tatrott
DB_USER=root
DB_PASS=root
STRIPE_SECRET_KEY=sk_test_...
```

**4. Importer la base de données**

Dans phpMyAdmin (ou via terminal) :
```sql
CREATE DATABASE tatrott;
```
Puis importer le fichier `tatrott.sql`.

**5. Lancer le serveur**

Démarrer MAMP et accéder à :
```
http://localhost:8888/bekakria/
```

---

## Sécurité

- Protection CSRF sur tous les formulaires
- Mots de passe hachés avec `password_hash` / `password_verify`
- Requêtes SQL préparées via PDO (aucune injection SQL possible)
- Credentials et clé Stripe dans `.env` (jamais commités)
- Vérification du paiement Stripe côté serveur avant validation de commande
- Transactions SQL atomiques pour la mise à jour du stock
- Filtre anti-insultes sur le chat (score TF-IDF)

---

## Auteur

Bekakria Ahmed — L3 MIASHS
