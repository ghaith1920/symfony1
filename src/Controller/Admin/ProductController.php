<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/product')]
class ProductController extends AbstractController
{
    #[Route('', name: 'admin_product_list')]
    public function list(ProductRepository $productRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        // Check if user is seller (not admin)
        $user = $this->getUser();
        $isSeller = in_array('ROLE_SELLER', $user->getRoles()) && !in_array('ROLE_ADMIN', $user->getRoles());
        
        // Sellers must be approved to access admin
        if ($isSeller && !$user->isSellerApproved()) {
            $this->addFlash('warning', 'Votre compte vendeur est en attente d\'approbation.');
            return $this->redirectToRoute('account_index');
        }
        
        if ($isSeller) {
            // Sellers can only see their own products (approved or pending)
            $products = $productRepository->findBy(['seller' => $user], ['id' => 'DESC']);
        } else {
            // Admins can see all products
            $products = $productRepository->findAll();
        }

        return $this->render('admin/product/list.html.twig', [
            'products' => $products,
            'isSeller' => $isSeller,
        ]);
    }

    #[Route('/new', name: 'admin_product_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        // Check if user is seller (not admin)
        $user = $this->getUser();
        $isSeller = in_array('ROLE_SELLER', $user->getRoles()) && !in_array('ROLE_ADMIN', $user->getRoles());
        
        // Sellers must be approved to create products
        if ($isSeller && !$user->isSellerApproved()) {
            $this->addFlash('warning', 'Votre compte vendeur est en attente d\'approbation.');
            return $this->redirectToRoute('account_index');
        }

        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $file */
            $file = $form->get('imageFile')->getData();
            if ($file) {
                $newFilename = uniqid().'.'.$file->guessExtension();
                $file->move($this->getParameter('kernel.project_dir').'/public/uploads/products', $newFilename);
                $product->setImageFilename($newFilename);
            }

            // If user is a seller, automatically assign them as the seller
            if ($isSeller) {
                $product->setSeller($user);
                $product->setIsApproved(false); // Requires admin approval
            } else {
                // Admin products are auto-approved
                $product->setIsApproved(true);
            }

            $em->persist($product);
            $em->flush();

            $this->addFlash('success', 'Produit créé');
            return $this->redirectToRoute('admin_product_list');
        }

        return $this->render('admin/product/new.html.twig', [
            'form' => $form->createView(),
            'isSeller' => $isSeller,
        ]);
    }
}
