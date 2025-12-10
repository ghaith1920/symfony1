<?php

namespace App\Controller;

use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/account/notifications')]
class NotificationController extends AbstractController
{
    #[Route('', name: 'account_notifications')]
    public function index(NotificationRepository $notificationRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $notifications = $notificationRepository->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC'],
            50
        );

        return $this->render('account/notifications/index.html.twig', [
            'notifications' => $notifications,
        ]);
    }

    #[Route('/mark-read/{id}', name: 'account_notifications_mark_read', methods: ['POST'])]
    public function markRead(int $id, NotificationRepository $notificationRepository, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $notification = $notificationRepository->find($id);
        if ($notification && $notification->getUser() === $this->getUser()) {
            $notification->setIsRead(true);
            $em->flush();
            return new JsonResponse(['success' => true]);
        }

        return new JsonResponse(['success' => false], 404);
    }

    #[Route('/unread-count', name: 'account_notifications_unread_count')]
    public function unreadCount(NotificationRepository $notificationRepository): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $count = $notificationRepository->count([
            'user' => $this->getUser(),
            'isRead' => false,
        ]);

        return new JsonResponse(['count' => $count]);
    }
}

