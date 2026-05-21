# Document d'architecture

## 1. Vue d'ensemble

Fight Club Portal est une application web Symfony 8 permettant :

- l'inscription d'un utilisateur via un formulaire public ;
- la validation du compte par lien email ;
- la definition initiale du mot de passe ;
- la connexion de l'utilisateur ;
- l'acces a une page d'accueil protegee.

L'application suit une architecture web MVC classique basee sur Symfony, avec Doctrine ORM pour la persistance, Twig pour le rendu HTML, Vite pour les assets front et MySQL comme base de donnees.

## 2. Composants techniques

### Backend

- `Symfony Framework 8` : routage, controleurs, securite, injections de dependances.
- `Doctrine ORM` : mapping de l'entite `User` vers MySQL.
- `Doctrine Migrations` : versionnement du schema.
- `Symfony Security` : authentification par formulaire et protection des routes.
- `Symfony Mailer` : envoi du mail de validation.

### Frontend

- `Twig` : rendu serveur des vues.
- `Vite` : pipeline de build et serveur de developpement.
- `Tailwind CSS` : styles utilitaires.
- `Stimulus` : support des comportements JavaScript si necessaire.

### Infrastructure locale

- `MySQL 8` via Docker Compose.
- `Mailpit` via Docker Compose pour l'inspection des emails en developpement.

## 3. Architecture logique

```mermaid
flowchart LR
    U[Utilisateur] --> B[Navigateur]
    B --> C[Controleurs Symfony]
    C --> F[Form Types]
    C --> S[Services Applicatifs]
    C --> R[Repositories Doctrine]
    R --> D[(MySQL)]
    S --> M[Symfony Mailer]
    M --> P[Mailpit ou fournisseur SMTP]
    C --> T[Templates Twig]
    T --> B
    V[Vite + Tailwind] --> B
```

## 4. Couches de l'application

### Presentation

- `AuthController` : connexion et deconnexion.
- `RegistrationController` : inscription, succes d'inscription, validation du compte.
- `HomeController` : page d'accueil protegee.
- `templates/` : vues Twig.

### Application

- `RegistrationMailer` : generation du lien absolu de validation et envoi d'email.
- `UserActivateCommand` : activation manuelle d'un utilisateur depuis la ligne de commande.

### Domaine

- `User` : unique entite metier persistante du projet.

### Infrastructure

- `UserRepository` : acces Doctrine a l'entite `User`.
- base MySQL et migrations Doctrine.
- transport mail via `MAILER_DSN`.

## 5. Flux applicatifs principaux

### Inscription

1. L'utilisateur ouvre `/register`.
2. `RegistrationController::register()` hydrate un objet `User` via `UserRegistrationFormType`.
3. Si le formulaire est valide, l'utilisateur est persiste avec :
   - `ROLE_USER`
   - `isApproved = false`
   - `validationToken` genere aleatoirement
4. L'utilisateur est redirige vers une page de succes.

### Activation et creation du mot de passe

1. Un mail de validation contient un lien vers `/register/validate/{token}`.
2. `RegistrationController::validate()` retrouve l'utilisateur par `validationToken`.
3. L'utilisateur saisit son mot de passe via `SetPasswordFormType`.
4. Le mot de passe est hashe, le compte est approuve, et un nouveau token est regenere.
5. L'utilisateur est redirige vers `/login`.

### Connexion

1. L'utilisateur saisit ses identifiants sur `/login`.
2. Le firewall Symfony authentifie a partir de l'email et du mot de passe stocke.
3. Les routes autres que login et inscription necessitent `ROLE_USER`.

## 6. Securite

- Authentification par formulaire Symfony.
- Hash du mot de passe via `PasswordHasherInterface`.
- Unicite de l'email en base et au niveau validation Symfony.
- Routes publiques limitees a l'inscription, au login et au lien de validation.
- Les autres routes sont protegees par `ROLE_USER`.

## 7. Choix d'architecture

- Architecture simple et monolithique adaptee a un projet de petite taille.
- Une seule entite persistante reduit la complexite du modele.
- Le token de validation sert a la fois d'activation et de securisation du premier mot de passe.
- La commande CLI d'activation permet un traitement manuel en contexte d'administration technique.

## 8. Limites actuelles

- Le domaine est concentre sur l'entite `User`; il n'existe pas encore de module de gestion des combats, clubs ou licences.
- Aucun back-office dedie n'est present pour activer les utilisateurs autrement que par email ou CLI.
- Le schema relationnel est volontairement minimal et ne contient pas encore de relations entre tables metier.