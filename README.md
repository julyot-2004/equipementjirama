# JIRAMA — Gestion des équipements informatiques

Application web full-stack réalisée avec **Laravel 13**, **PHP 8.3+**, **PostgreSQL** et **Bootstrap 5**. Elle reprend les entités et fonctionnalités du document de conception fourni.

## Fonctionnalités disponibles

- Authentification, déconnexion, sessions Laravel et limitation des tentatives de connexion.
- Gestion des comptes et contrôle d'accès selon quatre rôles.
- Tableau de bord avec statistiques sur les équipements, leur état, les affectations et les maintenances.
- Gestion des équipements (création, consultation, modification, recherche, filtres et archivage).
- Gestion CRUD des catégories, services, localisations et utilisateurs.
- Affectation d'un équipement à un utilisateur, retour et historique.
- Contrôle empêchant deux affectations actives simultanées d'un même équipement.
- Enregistrement et clôture des interventions de maintenance.
- Fiche détaillée d'un équipement avec historique des affectations et maintenances.
- Rapports par état, catégorie et localisation ; export de l'inventaire en CSV (ouvrable avec Excel).
- Interface française responsive pour ordinateur, tablette et Android.

## Rôles et droits proposés

| Profil | Accès |
|---|---|
| Administrateur | Tous les modules, comptes et paramétrages |
| Responsable informatique | Référentiels, équipements, affectations, maintenances et rapports |
| Technicien informatique | Consultation du parc et gestion des maintenances |
| Responsable de service | Consultation du matériel affecté à son service et rapports |

Les profils proviennent du document de conception et restent à valider auprès du service d'accueil de la JIRAMA.

## Prérequis

- PHP **8.3 ou supérieur** (PHP 8.4 conseillé), avec `pdo_pgsql`, `openssl`, `mbstring`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl` et `dom` activés. Pour exécuter les tests automatisés, activez aussi `pdo_sqlite`.
- Composer 2.
- PostgreSQL 15+ ou une version compatible.
- Navigateur récent.

Bootstrap, Bootstrap Icons et les polices sont chargés depuis un CDN. Une connexion Internet est requise pour les récupérer ; les vues Blade, styles personnalisés et scripts frontend sont inclus localement.

## Installation sous Windows (PowerShell)

1. Décompressez le ZIP et ouvrez PowerShell dans le dossier `jirama-gestion-equipements`.
2. Installez les dépendances et créez le fichier de configuration :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

3. Dans pgAdmin ou `psql`, créez la base :

```sql
CREATE DATABASE gestion_equipements_jirama;
```

4. Ouvrez `.env` et ajustez les identifiants PostgreSQL :

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gestion_equipements_jirama
DB_USERNAME=postgres
DB_PASSWORD=VOTRE_MOT_DE_PASSE_POSTGRES
```

5. Vérifiez que `pdo_pgsql` est activé dans le `php.ini` utilisé par PowerShell, puis initialisez la base et lancez le serveur :

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

6. Ouvrez **http://127.0.0.1:8000** dans le navigateur.

## Comptes de démonstration

Après `php artisan migrate --seed`, les comptes ci-dessous sont disponibles. Le mot de passe provisoire commun est **`Jirama2026!`**.

| Rôle | E-mail |
|---|---|
| Administrateur | `admin@jirama.local` |
| Responsable informatique | `informatique@jirama.local` |
| Technicien informatique | `technicien@jirama.local` |
| Responsable de service | `service@jirama.local` |

Ces comptes et les équipements ajoutés par le seeder sont des données fictives de démonstration, et non des données officielles de la JIRAMA. Changez les mots de passe et supprimez les données de démonstration avant tout déploiement ou usage réel.

## Commandes utiles

```powershell
php artisan route:list
php artisan optimize:clear
php artisan test
```

Pour recréer toutes les tables et réinsérer les données d'exemple (cette opération efface les données actuelles) :

```powershell
php artisan migrate:fresh --seed
```

## Modèle de données

Le schéma reprend les sept tables métier décrites dans le PDF :

- `services` : nom et description du service.
- `categories` : nom et description de la catégorie.
- `localisations` : lieu, adresse, bâtiment et salle.
- `users` : matricule, nom, prénom, fonction, e-mail, mot de passe haché, rôle, service et état du compte.
- `equipements` : code d'inventaire, désignation, marque, modèle, numéro de série, date et prix d'acquisition, état, catégorie, localisation et date d'archivage.
- `affectations` : équipement, utilisateur, dates d'affectation et de retour, observation.
- `maintenances` : équipement, date, type, description, coût et statut.

La table technique `password_reset_tokens` est ajoutée pour s'intégrer à la structure Laravel. Les tables et règles métier sont générées par les migrations.

## Structure du projet

```text
app/Http/Controllers/   Contrôleurs métiers et authentification
app/Http/Middleware/    Vérification des rôles
app/Models/             Modèles Eloquent
app/Providers/          Configuration du service provider
bootstrap/              Initialisation Laravel
config/                 Configuration application et PostgreSQL
database/migrations/    Schéma relationnel
database/seeders/       Données de démonstration
public/css/             Styles responsive
public/js/              Scripts frontend
resources/views/        Interfaces Blade
routes/web.php          Routes web et permissions
tests/                  Tests fonctionnels
```

## Validations à effectuer avant usage réel

Le PDF précise que les acteurs, règles d'affectation, catégories et exemples sont des propositions. Il faut confirmer avec le service d'accueil les rôles réellement autorisés, les règles d'affectation directe à un service ou à un utilisateur, les états possibles, les formats de codes inventaire et les rapports attendus. N'intégrez aucune donnée interne réelle de la JIRAMA sans autorisation.
