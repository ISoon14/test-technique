# Diagramme de classes UML

## 1. Portee

Le diagramme ci-dessous couvre les classes les plus structurantes du projet :

- l'entite metier `User` ;
- les controleurs web ;
- les formulaires Symfony ;
- le service d'envoi d'email ;
- le repository Doctrine ;
- la commande console d'activation.

## 2. Diagramme

```mermaid
classDiagram
    class User {
        -int id
        -string email
        -array roles
        -string password
        -string firstName
        -string lastName
        -string address
        -string addressComp
        -string zipCode
        -string city
        -string country
        -DateTime birthDate
        -string socialSecurityNumber
        -string fighterPseudo
        -string cerfaAccreditationNumber
        -string pokemonStarter
        -bool isApproved
        -string validationToken
        -DateTime passwordCreated
        +getId()
        +getEmail()
        +setEmail(email)
        +getRoles()
        +setRoles(roles)
        +getPassword()
        +setPassword(password)
        +isApproved()
        +setIsApproved(isApproved)
        +getValidationToken()
        +setValidationToken(token)
    }

    class UserRepository {
        +upgradePassword(user, newHashedPassword)
    }

    class RegistrationController {
        +register(request, em)
        +success(id)
        +validate(token, request, userRepository, em, passwordHasher)
    }

    class AuthController {
        +login(authenticationUtils)
        +logout()
    }

    class HomeController {
        +index()
    }

    class UserRegistrationFormType {
        +buildForm(builder, options)
        +configureOptions(resolver)
    }

    class SetPasswordFormType {
        +buildForm(builder, options)
        +configureOptions(resolver)
    }

    class RegistrationMailer {
        -TransportInterface mailer
        -UrlGeneratorInterface urlGenerator
        -string mailFrom
        +sendRegistrationEmail(user) bool
    }

    class UserActivateCommand {
        +execute(input, output) int
    }

    RegistrationController ..> User : cree et met a jour
    RegistrationController ..> UserRegistrationFormType : utilise
    RegistrationController ..> SetPasswordFormType : utilise
    RegistrationController ..> UserRepository : recherche par token
    RegistrationController ..> RegistrationMailer : flux fonctionnel associe
    AuthController ..> User : authentifie
    HomeController ..> User : lit la session
    UserRepository --> User : persiste
    RegistrationMailer ..> User : compose le lien de validation
    UserActivateCommand ..> UserRepository : charge par id
    UserActivateCommand ..> RegistrationMailer : envoie le mail
    UserActivateCommand ..> User : active le compte
```

## 3. Lecture du diagramme

- `User` concentre le modele de donnees metier.
- `RegistrationController` porte le cas d'usage principal de l'application.
- `RegistrationMailer` encapsule la logique d'envoi de lien de validation.
- `UserRepository` sert d'acces persistant et de point d'extension pour la mise a jour du hash des mots de passe.
- `UserActivateCommand` fournit un point d'entree technique hors HTTP.