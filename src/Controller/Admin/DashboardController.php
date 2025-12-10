<?php

namespace App\Controller\Admin;

use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        UserRepository $userRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // Get statistics
        $totalProducts = count($productRepository->findAll());
        $pendingProductsArray = $productRepository->findBy(['isApproved' => false]);
        $pendingProducts = count($pendingProductsArray);
        $totalOrders = count($orderRepository->findAll());
        $pendingOrdersArray = $orderRepository->findBy(['status' => 'PENDING']);
        $pendingOrders = count($pendingOrdersArray);
        
        // Get pending vendors
        $allUsers = $userRepository->findAll();
        $vendors = array_filter($allUsers, function($user) {
            return in_array('ROLE_SELLER', $user->getRoles()) && !in_array('ROLE_ADMIN', $user->getRoles());
        });
        $pendingVendors = array_filter($vendors, function($vendor) {
            return !$vendor->isSellerApproved();
        });

        return $this->render('admin/dashboard.html.twig', [
            'totalProducts' => $totalProducts,
            'pendingProducts' => $pendingProducts,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'pendingVendors' => count($pendingVendors),
        ]);
    }
}

