<?php

namespace App\Twig;

use App\Repository\NotificationRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class NotificationExtension extends AbstractExtension
{
    public function __construct(
        private NotificationRepository $notificationRepository,
        private Security $security
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('get_unread_notifications_count', [$this, 'getUnreadNotificationsCount']),
        ];
    }

    public function getUnreadNotificationsCount(): int
    {
        $user = $this->security->getUser();
        if (!$user) {
            return 0;
        }

        try {
            return $this->notificationRepository->count([
                'user' => $user,
                'isRead' => false,
            ]);
        } catch (\Exception $e) {
            return 0;
        }
    }
}

