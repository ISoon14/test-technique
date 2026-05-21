# Fight Club Portal

Application Symfony 8 avec authentification, inscription utilisateur, MySQL, Vite et Tailwind CSS.

## Prerequis

- PHP 8.4+
- Composer
- Node.js + npm
- Docker + Docker Compose
- Symfony CLI optionnel

## Lancement en local

### 1. Demarrer les services Docker

Le projet utilise MySQL et Mailpit via Docker Compose.

```bash
docker compose up -d
```

Services exposes par defaut :

- Application Symfony : `http://127.0.0.1:8000`
- Base MySQL : `127.0.0.1:3307`
- Mailpit SMTP : `127.0.0.1:1025`
- Interface Mailpit : `http://127.0.0.1:8025`

### 2. Installer les dependances

```bash
composer install
npm install
```

### 3. Configurer le mailer pour le developpement

Le fichier `.env` pointe actuellement vers Mailjet. Pour utiliser Mailpit en local, cree un fichier `.env.local` avec :

```dotenv
MAILER_DSN=smtp://127.0.0.1:1025
```

### 4. Creer la base et appliquer les migrations

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate
```

### 5. Lancer l'application

Dans un premier terminal, demarre le serveur Symfony :

```bash
symfony server:start
```

Si la Symfony CLI n'est pas installee, utilise a la place :

```bash
php -S 127.0.0.1:8000 -t public
```

Dans un second terminal, demarre Vite :

```bash
npm run dev
```

L'application est ensuite accessible sur `http://127.0.0.1:8000`.

## Premiere utilisation

### Inscription

La creation de compte est accessible sur :

- `http://127.0.0.1:8000/register`

Une fois l'utilisateur cree, l'application affiche son identifiant. Si besoin, tu peux activer manuellement le compte avec :

```bash
php bin/console app:user:activate <id>
```

Si `MAILER_DSN` pointe vers Mailpit, le mail de validation sera visible sur `http://127.0.0.1:8025`.

### Connexion

La page de connexion est accessible sur :

- `http://127.0.0.1:8000/login`

## Commandes utiles

```bash
docker compose down
php bin/console cache:clear
php bin/phpunit
npm run build
```

## Notes

- La base MySQL utilise par defaut la base `fightclub`.
- Le `DATABASE_URL` local par defaut pointe vers `mysql://symfony:symfony@127.0.0.1:3307/fightclub?serverVersion=8.0`.
- Le serveur web Symfony et Vite doivent tourner en parallele pour le developpement.