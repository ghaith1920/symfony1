<?php

namespace App\Controller;

use App\Entity\Message;
use App\Entity\Notification;
use App\Repository\MessageRepository;
use App\Repository\NotificationRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/account/messages')]
class MessageController extends AbstractController
{
    #[Route('', name: 'account_messages')]
    public function index(MessageRepository $messageRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();
        
        // Get all messages involving current user
        $allMessages = $messageRepository->createQueryBuilder('m')
            ->where('m.sender = :user OR m.receiver = :user')
            ->setParameter('user', $user)
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
        
        // Get unique conversations with last message and unread count
        $conversations = [];
        foreach ($allMessages as $msg) {
            $otherUser = $msg->getSender() === $user ? $msg->getReceiver() : $msg->getSender();
            $otherUserId = $otherUser->getId();
            
            if (!isset($conversations[$otherUserId])) {
                $conversations[$otherUserId] = [
                    'user' => $otherUser,
                    'lastMessage' => $msg,
                    'unreadCount' => 0,
                ];
            } else {
                // Update if this is a more recent message
                if ($msg->getCreatedAt() > $conversations[$otherUserId]['lastMessage']->getCreatedAt()) {
                    $conversations[$otherUserId]['lastMessage'] = $msg;
                }
            }
            
            // Count unread messages
            if ($msg->getReceiver() === $user && !$msg->isRead()) {
                $conversations[$otherUserId]['unreadCount']++;
            }
        }
        
        // Sort by last message date
        usort($conversations, function($a, $b) {
            return $b['lastMessage']->getCreatedAt() <=> $a['lastMessage']->getCreatedAt();
        });

        return $this->render('account/messages/index.html.twig', [
            'conversations' => $conversations,
        ]);
    }

    #[Route('/conversation/{id}', name: 'account_messages_conversation')]
    public function conversation(int $id, UserRepository $userRepository, MessageRepository $messageRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $otherUser = $userRepository->find($id);
        if (!$otherUser) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        $currentUser = $this->getUser();

        // Get all messages between current user and other user
        $messages = $messageRepository->createQueryBuilder('m')
            ->where('(m.sender = :currentUser AND m.receiver = :otherUser) OR (m.sender = :otherUser AND m.receiver = :currentUser)')
            ->setParameter('currentUser', $currentUser)
            ->setParameter('otherUser', $otherUser)
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();

        // Mark received messages as read
        foreach ($messages as $message) {
            if ($message->getReceiver() === $currentUser && !$message->isRead()) {
                $message->setIsRead(true);
                $message->setReadAt(new \DateTime());
                $em->persist($message);
            }
        }
        $em->flush();

        return $this->render('account/messages/conversation.html.twig', [
            'otherUser' => $otherUser,
            'messages' => $messages,
        ]);
    }

    #[Route('/send/{id}', name: 'account_messages_send', methods: ['POST'])]
    public function send(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $receiver = $userRepository->find($id);
        if (!$receiver) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        $content = $request->request->get('content');
        if (empty($content)) {
            $this->addFlash('error', 'Le message ne peut pas être vide.');
            return $this->redirectToRoute('account_messages_conversation', ['id' => $id]);
        }

        $message = new Message();
        $message->setSender($this->getUser());
        $message->setReceiver($receiver);
        $message->setContent($content);

        // Create notification for receiver
        $notification = new Notification();
        $notification->setUser($receiver);
        $notification->setType('message');
        $notification->setMessage('Vous avez reçu un nouveau message de ' . $this->getUser()->getFirstname() . ' ' . $this->getUser()->getLastname());
        $notification->setRelatedMessage($message);

        $em->persist($message);
        $em->persist($notification);
        $em->flush();

        $this->addFlash('success', 'Message envoyé avec succès.');
        return $this->redirectToRoute('account_messages_conversation', ['id' => $id]);
    }

    #[Route('/new', name: 'account_messages_new')]
    public function new(Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if ($request->isMethod('POST')) {
            $receiverId = $request->request->get('receiver_id');
            $content = $request->request->get('content');

            if ($receiverId && $content) {
                $receiver = $userRepository->find($receiverId);
                if ($receiver) {
                    $message = new Message();
                    $message->setSender($this->getUser());
                    $message->setReceiver($receiver);
                    $message->setContent($content);

                    $notification = new Notification();
                    $notification->setUser($receiver);
                    $notification->setType('message');
                    $notification->setMessage('Vous avez reçu un nouveau message de ' . $this->getUser()->getFirstname() . ' ' . $this->getUser()->getLastname());
                    $notification->setRelatedMessage($message);

                    $em->persist($message);
                    $em->persist($notification);
                    $em->flush();

                    $this->addFlash('success', 'Message envoyé avec succès.');
                    return $this->redirectToRoute('account_messages_conversation', ['id' => $receiverId]);
                }
            }
        }

        $users = $userRepository->findAll();
        // Remove current user from list
        $users = array_filter($users, function($user) {
            return $user->getId() !== $this->getUser()->getId();
        });

        return $this->render('account/messages/new.html.twig', [
            'users' => $users,
        ]);
    }
}

