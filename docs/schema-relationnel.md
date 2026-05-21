# Schema relationnel

## 1. Vue d'ensemble

Le schema relationnel actuel est compose de deux tables :

- `user` : table metier principale ;

Il n'existe pas encore de relation entre tables metier. Le modele est donc centré sur une seule entite persistante.

## 2. Dictionnaire des tables

### Table `user`

| Colonne | Type | Nullable | Contraintes | Description |
| --- | --- | --- | --- | --- |
| `id` | INT | Non | PK, auto increment | Identifiant technique |
| `email` | VARCHAR(180) | Non | Unique | Identifiant de connexion |
| `roles` | JSON | Non |  | Roles Symfony |
| `password` | VARCHAR(255) | Oui |  | Mot de passe hashe |
| `first_name` | VARCHAR(255) | Non |  | Prenom |
| `last_name` | VARCHAR(255) | Non |  | Nom |
| `address` | VARCHAR(255) | Non |  | Adresse principale |
| `address_comp` | VARCHAR(255) | Non |  | Complement d'adresse |
| `zip_code` | VARCHAR(20) | Non |  | Code postal |
| `city` | VARCHAR(100) | Non |  | Ville |
| `country` | VARCHAR(100) | Non |  | Pays |
| `birth_date` | DATE | Non |  | Date de naissance |
| `social_security_number` | VARCHAR(15) | Non |  | Numero de securite sociale |
| `fighter_pseudo` | VARCHAR(255) | Non |  | Pseudonyme de combattant |
| `cerfa_accreditation_number` | VARCHAR(255) | Non |  | Numero d'accreditation |
| `pokemon_starter` | VARCHAR(255) | Non |  | Starter choisi lors de l'inscription |
| `is_approved` | TINYINT | Non |  | Statut d'approbation |
| `validation_token` | VARCHAR(128) | Non |  | Jeton de validation |
| `password_created` | DATETIME | Oui |  | Date de creation du mot de passe |


## 3. Schema entite-relation

```mermaid
erDiagram
    USER {
        INT id PK
        VARCHAR email UK
        JSON roles
        VARCHAR password
        VARCHAR first_name
        VARCHAR last_name
        VARCHAR address
        VARCHAR address_comp
        VARCHAR zip_code
        VARCHAR city
        VARCHAR country
        DATE birth_date
        VARCHAR social_security_number
        VARCHAR fighter_pseudo
        VARCHAR cerfa_accreditation_number
        VARCHAR pokemon_starter
        BOOLEAN is_approved
        VARCHAR validation_token
        DATETIME password_created
    }
```

## 4. Contraintes et remarques

- `email` est unique et constitue l'identifiant fonctionnel principal d'un utilisateur.
- `password` est nullable pour permettre une phase d'inscription avant la creation effective du mot de passe.
- `validation_token` est obligatoire et sert a securiser l'activation du compte.
- `roles` est stocke en JSON afin de rester compatible avec le systeme de securite Symfony.

## 5. Evolution probable du schema

Si le projet evolue, les tables suivantes pourraient apparaitre :

- `club`
- `fight`
- `license`
- `document`
- `approval_history`

Cela permettrait de sortir progressivement certaines informations du profil `user` vers des sous-domaines plus specialises.