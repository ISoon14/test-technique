<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RegisterControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get('doctrine.orm.entity_manager');

        $userRepository = $this->entityManager->getRepository(User::class);

        foreach ($userRepository->findAll() as $user) {
            $this->entityManager->remove($user);
        }

        $this->entityManager->flush();
        $this->client->disableReboot();
    }

    public function testIndex(): void
    {
        $this->client->request('GET', '/register');

        self::assertResponseIsSuccessful();
    }

    public function testRegisterRejectsDuplicateEmail(): void
    {
        $existingUser = (new User())
            ->setLastName('Doe')
            ->setFirstName('Jane')
            ->setEmail('existing@example.com')
            ->setFighterPseudo('IronJane')
            ->setAddress('1 rue du Test')
            ->setAddressComp('')
            ->setZipCode('75001')
            ->setCity('Paris')
            ->setCountry('France')
            ->setBirthDate(new \DateTime('2000-01-01'))
            ->setSocialSecurityNumber('123456789012345')
            ->setCerfaAccreditationNumber('CERFA-001')
            ->setPokemonStarter('Pikachu')
            ->setIsApproved(false)
            ->setValidationToken('existing-token');

        $this->entityManager->persist($existingUser);
        $this->entityManager->flush();

        $this->client->request('GET', '/register');

        $this->client->submitForm('Enregistrer', [
            'user_registration_form[lastName]' => 'Dupont',
            'user_registration_form[firstName]' => 'Jean',
            'user_registration_form[email]' => 'existing@example.com',
            'user_registration_form[fighterPseudo]' => 'LeFrappeur',
            'user_registration_form[address]' => '10 avenue du Ring',
            'user_registration_form[addressComp]' => '',
            'user_registration_form[zipCode]' => '69001',
            'user_registration_form[city]' => 'Lyon',
            'user_registration_form[country]' => 'France',
            'user_registration_form[birthDate]' => '1999-05-20',
            'user_registration_form[socialSecurityNumber]' => '987654321098765',
            'user_registration_form[cerfaAccreditationNumber]' => 'CERFA-002',
            'user_registration_form[pokemonStarter]' => 'Bulbizarre',
        ]);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('form', 'Cet email est deja utilisé.');
        self::assertSame(1, $this->entityManager->getRepository(User::class)->count([]));
    }

    public function testValidateTokenApprovesUser(): void
    {
        $token = str_repeat('a', 64);

        $user = (new User())
            ->setLastName('Doe')
            ->setFirstName('Jane')
            ->setEmail('validate@example.com')
            ->setFighterPseudo('IronJane')
            ->setAddress('1 rue du Test')
            ->setAddressComp('')
            ->setZipCode('75001')
            ->setCity('Paris')
            ->setCountry('France')
            ->setBirthDate(new \DateTime('2000-01-01'))
            ->setSocialSecurityNumber('123456789012345')
            ->setCerfaAccreditationNumber('CERFA-001')
            ->setPokemonStarter('Pikachu')
            ->setIsApproved(false)
            ->setValidationToken($token);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $this->client->request('GET', sprintf('/register/validate/%s', $token));

        self::assertResponseIsSuccessful();

        $this->client->submitForm('Activer mon compte', [
            'set_password_form[plainPassword][first]' => 'password123',
            'set_password_form[plainPassword][second]' => 'password123',
        ]);

        self::assertResponseRedirects('/login');

        $this->entityManager->clear();

        $validatedUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'validate@example.com']);

        self::assertNotNull($validatedUser);
        self::assertTrue($validatedUser->isApproved());
        self::assertNotNull($validatedUser->getPassword());
        self::assertNotNull($validatedUser->getPasswordCreated());
        self::assertNotSame($token, $validatedUser->getValidationToken());
    }
}
