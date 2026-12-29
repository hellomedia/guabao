<?php

namespace Pack\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\DisabledException;
use Symfony\Component\Security\Core\Exception\LockedException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Refuses locked and closed accounts, at login and on every request (user_checker_on_refresh in
 * security.yaml): keep it cheap, no query here.
 *
 * The "enabled" flag is not checked: it is false by default and nothing used it before, so an
 * existing account could be refused by surprise.
 */
class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        if (!$user instanceof User) {
            return;
        }

        if ($user->isLocked()) {
            $exception = new LockedException('User account is locked.');
            $exception->setUser($user);

            throw $exception;
        }

        if ($user->isClosed()) {
            $exception = new DisabledException('User account is closed.');
            $exception->setUser($user);

            throw $exception;
        }
    }

    public function checkPostAuth(UserInterface $user, ?TokenInterface $token = null): void {}
}
