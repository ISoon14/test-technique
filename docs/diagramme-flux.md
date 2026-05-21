# Diagramme de flux UML

## 1. Objet

Ce diagramme decrit le flux principal d'inscription, d'activation et de connexion d'un utilisateur.

## 2. Diagramme

```mermaid
flowchart TD
    A[Utilisateur ouvre /register] --> B[Affichage du formulaire d'inscription]
    B --> C{Formulaire valide ?}
    C -- Non --> B
    C -- Oui --> D[Creation du User]
    D --> E[Initialisation ROLE_USER]
    E --> F[isApproved = false]
    F --> G[Generation validationToken]
    G --> H[Persistance en base]
    H --> I[Page de succes avec identifiant]
    I --> J{Activation manuelle requise ?}
    J -- Oui --> K[Commande app:user:activate id]
    K --> L[Envoi email de validation]
    J -- Non --> L
    L --> M[Utilisateur ouvre le lien /register/validate/token]
    M --> N{Token valide ?}
    N -- Non --> O[Erreur 404]
    N -- Oui --> P[Affichage du formulaire de mot de passe]
    P --> Q{Mot de passe valide ?}
    Q -- Non --> P
    Q -- Oui --> R[Hash du mot de passe]
    R --> S[isApproved = true]
    S --> T[passwordCreated renseigne]
    T --> U[Regeneration du validationToken]
    U --> V[Mise a jour en base]
    V --> W[Redirection vers /login]
    W --> X[Saisie email + mot de passe]
    X --> Y{Authentification OK ?}
    Y -- Non --> W
    Y -- Oui --> Z[Acces a la page d'accueil protegee]
```

## 3. Interpretation

- Le compte est cree avant le choix du mot de passe.
- Le jeton de validation constitue le mecanisme central du flux d'activation.
- L'activation peut etre assistee par une commande CLI, ce qui facilite un processus semi-manuel.
- L'acces a l'accueil n'est possible qu'apres authentification reussie.