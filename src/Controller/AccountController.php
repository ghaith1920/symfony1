<?php

namespace App\Controller;

use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/account')]
class AccountController extends AbstractController
{
    #[Route('', name: 'account_index')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        return $this->render('account/index.html.twig');
    }

    #[Route('/orders', name: 'account_orders')]
    public function orders(OrderRepository $orderRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $orders = $orderRepository->findBy(['user' => $this->getUser()], ['id' => 'DESC']);

        return $this->render('account/orders.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/become-seller', name: 'account_become_seller', methods: ['POST'])]
    public function becomeSeller(EntityManagerInterface $em, Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();
        $roles = $user->getRoles();

        // Check if user is already a seller or admin
        if (in_array('ROLE_SELLER', $roles) || in_array('ROLE_ADMIN', $roles)) {
            $this->addFlash('info', 'Vous êtes déjà vendeur.');
            return $this->redirectToRoute('account_index');
        }

        // Add seller role but don't approve yet - needs admin approval
        $roles[] = 'ROLE_SELLER';
        $user->setRoles(array_unique($roles));
        $user->setIsSellerApproved(false); // Requires admin approval
        
        $em->flush();

        $this->addFlash('success', 'Votre demande de devenir vendeur a été envoyée. Elle sera examinée par un administrateur.');
        return $this->redirectToRoute('account_index');
    }
}
