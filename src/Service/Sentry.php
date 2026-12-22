<?php

namespace App\Service;

use App\Entity\User;
use Sentry\Event;
use Sentry\UserDataBag;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * before_send callback (config/packages/sentry.yaml): last chance to change an event before it is sent.
 * https://docs.sentry.io/platforms/php/guides/symfony/configuration/options/#before_send
 *
 * With send_default_pii: true, the bundle sends User::getUserIdentifier() as the user id: the email.
 * Send only the database id of logged-in users instead, and the IP of anonymous visitors
 * (links the errors caused by a same bot).
 */
class Sentry
{
    public function __construct(
        private Security $security,
        private RequestStack $requestStack,
    ) {}

    public function __invoke(Event $event): Event
    {
        $request = $this->requestStack->getCurrentRequest();

        // console command or queue worker
        if (!$request) {
            return $event;
        }

        $user = $this->security->getUser();
        $userData = new UserDataBag();

        if ($user instanceof User) {
            $userData->setId($user->getId());
        } else {
            $userData->setIpAddress($request->getClientIp());
        }

        $event->setUser($userData);

        return $event;
    }
}
