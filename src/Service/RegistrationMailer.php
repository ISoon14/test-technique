<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class RegistrationMailer
{
    public function __construct(
        private TransportInterface $mailer,
        private UrlGeneratorInterface $urlGenerator,
        #[Autowire(param: 'app.mail_from')]
        private string $mailFrom,
    ) {
    }

    public function sendRegistrationEmail(User $user): bool
    {
        $link = $this->urlGenerator->generate(
            'app_register_validate',
            ['token' => $user->getValidationToken()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        $escapedLink = htmlspecialchars($link, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $email = (new Email())
            ->from($this->mailFrom)
            ->to($user->getEmail())
            ->subject('Bienvenue sur notre plateforme !')
            ->text("Merci de vous etre inscrit.\n\nPour valider votre compte, veuillez cliquer sur le lien suivant :\n$link")
            ->html(
                '<p>Merci de vous être inscrit.</p>'
                . '<p>Pour valider votre compte, veuillez cliquer sur le lien suivant :</p>'
                . '<p><a href="' . $escapedLink . '">' . $escapedLink . '</a></p>'
            );

        try {
            $sentMessage = $this->mailer->send($email);

            return $sentMessage !== null;
        } catch (TransportExceptionInterface $exception) {
            return false;
        }
    }
}