<?php

namespace App\Controller\Admin;

use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/orders')]
class OrderController extends AbstractController
{
    #[Route('', name: 'admin_order_list')]
    public function list(OrderRepository $orderRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $orders = $orderRepository->findBy([], ['id' => 'DESC']);

        return $this->render('admin/order/list.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/accept/{id}', name: 'admin_order_accept', methods: ['POST'])]
    public function accept(int $id, OrderRepository $orderRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $order = $orderRepository->find($id);
        if (!$order) {
            $this->addFlash('error', 'Commande introuvable.');
            return $this->redirectToRoute('admin_order_list');
        }

        $order->setStatus('PROCESSING');
        $em->flush();

        $this->addFlash('success', 'Commande acceptée et en cours de traitement.');
        return $this->redirectToRoute('admin_order_list');
    }

    #[Route('/reject/{id}', name: 'admin_order_reject', methods: ['POST'])]
    public function reject(int $id, OrderRepository $orderRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $order = $orderRepository->find($id);
        if (!$order) {
            $this->addFlash('error', 'Commande introuvable.');
            return $this->redirectToRoute('admin_order_list');
        }

        $order->setStatus('CANCELLED');
        $em->flush();

        $this->addFlash('success', 'Commande rejetée.');
        return $this->redirectToRoute('admin_order_list');
    }
}

