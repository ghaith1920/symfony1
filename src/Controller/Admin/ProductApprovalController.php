<?php

namespace App\Controller\Admin;

use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/products/approval')]
class ProductApprovalController extends AbstractController
{
    #[Route('', name: 'admin_product_approval')]
    public function index(ProductRepository $productRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // Get all unapproved products
        $products = $productRepository->findBy(['isApproved' => false], ['id' => 'DESC']);

        return $this->render('admin/product/approval.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/approve/{id}', name: 'admin_product_approve', methods: ['POST'])]
    public function approve(int $id, ProductRepository $productRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $product = $productRepository->find($id);
        if (!$product) {
            $this->addFlash('error', 'Produit introuvable.');
            return $this->redirectToRoute('admin_product_approval');
        }

        $product->setIsApproved(true);
        $em->flush();

        $this->addFlash('success', 'Produit approuvé avec succès.');
        return $this->redirectToRoute('admin_product_approval');
    }

    #[Route('/reject/{id}', name: 'admin_product_reject', methods: ['POST'])]
    public function reject(int $id, ProductRepository $productRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $product = $productRepository->find($id);
        if (!$product) {
            $this->addFlash('error', 'Produit introuvable.');
            return $this->redirectToRoute('admin_product_approval');
        }

        $em->remove($product);
        $em->flush();

        $this->addFlash('success', 'Produit rejeté et supprimé.');
        return $this->redirectToRoute('admin_product_approval');
    }
}

