<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\RegistrationMailer;

class MailController
{
    public function __construct(private RegistrationMailer $registrationMailer)
    {
    }

    public function sendMailRegister(User $user): void
    {
        $this->registrationMailer->sendRegistrationEmail($user);
    }
}
