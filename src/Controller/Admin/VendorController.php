<?php

namespace App\Controller\Admin;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/vendors')]
class VendorController extends AbstractController
{
    #[Route('', name: 'admin_vendor_list')]
    public function list(UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // Get all users with ROLE_SELLER
        $allUsers = $userRepository->findAll();
        $vendors = array_filter($allUsers, function($user) {
            return in_array('ROLE_SELLER', $user->getRoles()) && !in_array('ROLE_ADMIN', $user->getRoles());
        });

        return $this->render('admin/vendor/list.html.twig', [
            'vendors' => $vendors,
        ]);
    }

    #[Route('/approve/{id}', name: 'admin_vendor_approve', methods: ['POST'])]
    public function approve(int $id, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $vendor = $userRepository->find($id);
        if (!$vendor || !in_array('ROLE_SELLER', $vendor->getRoles())) {
            $this->addFlash('error', 'Vendeur introuvable.');
            return $this->redirectToRoute('admin_vendor_list');
        }

        $vendor->setIsSellerApproved(true);
        $em->flush();

        $this->addFlash('success', 'Vendeur approuvé avec succès.');
        return $this->redirectToRoute('admin_vendor_list');
    }

    #[Route('/reject/{id}', name: 'admin_vendor_reject', methods: ['POST'])]
    public function reject(int $id, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $vendor = $userRepository->find($id);
        if (!$vendor || !in_array('ROLE_SELLER', $vendor->getRoles())) {
            $this->addFlash('error', 'Vendeur introuvable.');
            return $this->redirectToRoute('admin_vendor_list');
        }

        // Remove seller role
        $roles = $vendor->getRoles();
        $roles = array_filter($roles, fn($role) => $role !== 'ROLE_SELLER');
        $vendor->setRoles(array_values($roles));
        $vendor->setIsSellerApproved(false);
        $em->flush();

        $this->addFlash('success', 'Demande de vendeur rejetée.');
        return $this->redirectToRoute('admin_vendor_list');
    }
}

