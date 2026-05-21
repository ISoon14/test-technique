<?php

namespace App\Command;

use App\Repository\UserRepository;
use App\Service\RegistrationMailer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:user:activate',
    description: 'Active un utilisateur via son ID',
)]
class UserActivateCommand extends Command
{
    private UserRepository $userRepository;
    private EntityManagerInterface $entityManager;
    private RegistrationMailer $registrationMailer;

    public function __construct(
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        RegistrationMailer $registrationMailer,
    ) {
        $this->userRepository = $userRepository;
        $this->entityManager = $entityManager;
        $this->registrationMailer = $registrationMailer;

        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('id', InputArgument::REQUIRED, 'ID de l’utilisateur à activer');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $id = $input->getArgument('id');

        $user = $this->userRepository->find($id);

        if (!$user)
        {
            $output->writeln('<error>Utilisateur introuvable</error>');
            return Command::FAILURE;
        }

        if ($user->getValidationToken() == null)
        {
            $user->setValidationToken(bin2hex(random_bytes(32)));
        }

        if ($user->isApproved())
        {
            $output->writeln('<comment>Utilisateur déjà activé</comment>');

            if ($user->getPasswordCreated() == null)
            {
                $this->registrationMailer->sendRegistrationEmail($user);
                $output->writeln('<info>Email de validation renvoyé</info>');
            }

            return Command::SUCCESS;
        }

        $user->setIsApproved(true);

        $this->entityManager->flush();

        $output->writeln('<info>Utilisateur activé avec succès</info>');

        $this->registrationMailer->sendRegistrationEmail($user);

        return Command::SUCCESS;
    }
}
