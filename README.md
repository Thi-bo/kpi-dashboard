# KPI Dashboard - Backend API

API REST sécurisée par JWT affichant des indicateurs clés de performance (KPI) calculés depuis l'API publique [REST Countries](https://restcountries.com).

---

## Stack Technique

| Technologie | Version | Rôle |
|---|---|---|
| **Laravel** | 11.x | Framework PHP |
| **PHP** | 8.2+ | Langage backend |
| **tymon/jwt-auth** | ^2.2 | Authentification JWT |
| **darkaonline/l5-swagger** | ^10.1 | Documentation OpenAPI 3.0 |
| **SQLite** | - | Base de données (dev) |
| **REST Countries API** | v3.1 | Source des données KPI |

---

## Installation

### Prérequis

- PHP 8.2+
- Composer
- Extension PHP : `pdo_sqlite`, `openssl`, `mbstring`, `tokenizer`

### Étapes

```bash
# 1. Cloner le dépôt
git clone <url-du-repo>
cd kpi-dashboard

# 2. Installer les dépendances
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Générer le secret JWT
php artisan jwt:secret

# 6. Créer la base de données et exécuter les migrations
php artisan migrate --seed

# 7. Générer la documentation Swagger
php artisan l5-swagger:generate

# 8. Démarrer le serveur
php artisan serve
```

L'API est disponible sur `http://localhost:8000`

---

## Endpoints

### POST /api/auth/login

Authentification et obtention du token JWT.

**Credentials par défaut :**
- Email : `admin@kpi-dashboard.com`
- Mot de passe : `admin123`

**Request :**
```json
{
  "email": "admin@kpi-dashboard.com",
  "password": "admin123"
}
```

**Response 200 :**
```json
{
  "status_code": 200,
  "success": true,
  "message": "Connexion réussie.",
  "data": {
    "access_token": "eyJ0eXAiOiJKV1Qi...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
      "uuid": "...",
      "name": "Admin",
      "email": "admin@kpi-dashboard.com"
    }
  }
}
```

---

### GET /api/kpi *(protégé JWT)*

Retourne les KPI calculés depuis l'API REST Countries.

**Headers requis :**
```
Authorization: Bearer {token}
```

**Response 200 :**
```json
{
  "status_code": 200,
  "success": true,
  "message": "Les KPI ont été récupérés avec succès.",
  "data": {
    "total_countries": 250,
    "total_continents": 7,
    "continents": ["Africa", "Asia", "Europe", "North America", "Oceania", "South America", "Antarctica"],
    "total_population": 8019495460,
    "average_population": 32077982,
    "most_populous_country": {
      "name": "India",
      "population": 1417492000,
      "flag": "🇮🇳",
      "region": "Asia"
    },
    "computed_at": "2026-03-04T10:00:00+00:00"
  }
}
```

**KPI calculés :**

| KPI | Description |
|---|---|
| `total_countries` | Nombre total de pays |
| `total_continents` | Nombre de continents distincts |
| `total_population` | Population mondiale cumulée |
| `average_population` | Population moyenne par pays |
| `most_populous_country` | Pays avec la plus grande population |

---

### Paramètre multilingue

Tous les endpoints acceptent un paramètre `lang` (query string) :

```
POST /api/auth/login?lang=en
GET /api/kpi?lang=fr
```

Valeurs supportées : `fr` (défaut), `en`

---

## Documentation Swagger

La documentation interactive OpenAPI est disponible à :

```
http://localhost:8000/api/documentation
```

---

## Sécurité

### Erreurs JWT

| Code | Message (FR) | Cause |
|---|---|---|
| 401 | Token d'authentification manquant. | Header Authorization absent |
| 401 | Le token fourni est invalide. | Token malformé |
| 401 | Votre session a expiré. | Token expiré |
| 401 | Ce token a été révoqué. | Token blacklisté |

---

## Architecture

Le projet suit une **architecture en couches** stricte

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php          # Base + annotations Swagger
│   │   ├── Auth/
│   │   │   └── AuthController.php  # POST /auth/login
│   │   └── KpiController.php       # GET /api/kpi
│   ├── Middleware/
│   │   └── JwtAuthMiddleware.php   # Vérification JWT
│   └── Resources/
│       └── KpiResource.php         # Transformation API
├── Services/
│   ├── Auth/
│   │   └── AuthService.php         # Logique d'authentification
│   └── KpiService.php              # Calcul des KPI
├── Repositories/
│   ├── BaseRepository.php          # CRUD générique
│   └── UserRepository.php          # Accès données utilisateur
├── Validators/
│   └── Auth/
│       └── LoginValidator.php      # Validation du login
├── Models/
│   └── User.php                    # Modèle JWT-compatible
├── Traits/
│   └── HasUuid.php                 # Génération UUID automatique
├── Helpers/
│   └── ApiResponseHelper.php       # Standardisation des réponses
└── Messages/
    ├── GeneralMessages.php         # Messages généraux FR/EN
    ├── AuthMessages.php            # Messages d'auth FR/EN
    └── KpiMessages.php             # Messages KPI FR/EN
```

### Flux d'une requête

```
Request → Route → Middleware (JWT) → Controller → Validator → Service → Repository → Response
```

### Patterns utilisés

- **Repository Pattern** : Abstraction de la couche d'accès aux données
- **Service Layer Pattern** : Logique métier centralisée
- **Dependency Injection** : Via le container Laravel
- **UUID Trait** : Identification sécurisée sans ID incrémental
- **API Resources** : Transformation uniforme des réponses

---

## Configuration

Variables d'environnement clés (`.env`) :

```env
APP_URL=http://localhost:8000

# Base de données
DB_CONNECTION=sqlite

# JWT
JWT_SECRET=<généré par jwt:secret>
JWT_TTL=60              # Durée du token en minutes
JWT_REFRESH_TTL=20160   # Durée du refresh en minutes

# REST Countries API
REST_COUNTRIES_URL=https://restcountries.com/v3.1/all?fields=name,population,continents,region,flag

# Swagger
L5_SWAGGER_CONST_HOST=http://localhost:8000
```

---

## Axes d'amélioration possibles

### Performance
- **Cache Redis** : Remplacer le cache SQLite par Redis pour les données REST Countries
- **Rate Limiting** : Throttling par utilisateur (ex: 60 req/min)
- **HTTP Client Caching** : Implémenter une stratégie de cache HTTP (ETag, Last-Modified)

### Sécurité
- **Refresh Tokens** : Endpoint `POST /api/auth/refresh` pour renouveler le JWT
- **Blacklist JWT** : Endpoint `POST /api/auth/logout` pour invalider les tokens
- **2FA** : Double authentification pour l'admin
- **CORS** : Restriction des origines autorisées en production

### Fonctionnalités
- **API Versioning** : Préfixe `/api/v1/` pour la gestion des versions
- **Pagination** : Pour les futures listes de ressources
- **Filtres par continent** : `GET /api/kpi?continent=Europe`
- **Historique** : Archivage des snapshots KPI en base de données

### Infrastructure
- **Docker** : Containerisation avec Docker Compose
- **CI/CD** : GitHub Actions pour les tests et déploiement
- **MySQL/PostgreSQL** : Migration vers une base de données robuste en production
- **Queue Workers** : Pré-calcul des KPI via des jobs asynchrones

### Code
- **Tests** : Couverture par tests unitaires (Services) et fonctionnels (API)
- **CQRS** : Séparation lecture/écriture pour les futures fonctionnalités
- **Events/Listeners** : Découplage avec les événements Laravel

---

## Tests

```bash
# Lancer tous les tests
php artisan test

# Lancer un test spécifique
php artisan test --filter=AuthTest

# Avec couverture de code
php artisan test --coverage
```

---

## Commandes artisan utiles

```bash
# Vider tous les caches
php artisan optimize:clear

# Régénérer la documentation
php artisan l5-swagger:generate

# Lister les routes
php artisan route:list

# Réinitialiser la BDD
php artisan migrate:fresh --seed
```

---

**Version :** 1.0.0  
**Framework :** Laravel 11.x  
**PHP :** 8.2+  
**Date :** Mars 2026
