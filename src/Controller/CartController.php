<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart_index')]
    public function index(Request $request, ProductRepository $productRepository): Response
    {
        // Prevent admins from accessing cart
        if ($this->isGranted('ROLE_ADMIN')) {
            $this->addFlash('warning', 'Les administrateurs ne peuvent pas acheter de produits.');
            return $this->redirectToRoute('home');
        }

        $cart = $request->getSession()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = $productRepository->find($productId);
            if ($product && $product->isApproved()) {
                $subtotal = $qty * (float) $product->getPrice();
                $items[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        // Prevent admins from adding to cart
        if ($this->isGranted('ROLE_ADMIN')) {
            $this->addFlash('warning', 'Les administrateurs ne peuvent pas acheter de produits.');
            return $this->redirectToRoute('home');
        }

        $product = $productRepository->find($id);
        if (!$product || !$product->isApproved()) {
            $this->addFlash('error', 'Produit non disponible.');
            return $this->redirectToRoute('home');
        }

        $cart = $request->getSession()->get('cart', []);
        if (!isset($cart[$id])) {
            $cart[$id] = 0;
        }
        $cart[$id]++;
        $request->getSession()->set('cart', $cart);

        $this->addFlash('success', 'Produit ajouté au panier.');
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, Request $request): Response
    {
        $cart = $request->getSession()->get('cart', []);
        unset($cart[$id]);
        $request->getSession()->set('cart', $cart);

        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/checkout', name: 'cart_checkout')]
    public function checkout(Request $request, ProductRepository $productRepository, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $cart = $request->getSession()->get('cart', []);
        if (empty($cart)) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('home');
        }

        $order = new Order();
        $order->setUser($this->getUser());
        $order->setReference(uniqid('CMD-'));
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = $productRepository->find($productId);
            if (!$product) {
                continue;
            }

            $item = new OrderItem();
            $item->setProduct($product);
            $item->setQuantity($qty);
            $item->setUnitPrice($product->getPrice());
            $item->setSubtotal((string) ($qty * (float) $product->getPrice()));

            $order->addItem($item);
            $total += $qty * (float) $product->getPrice();
        }

        $order->setTotal((string) $total);
        $order->setStatus('PENDING');

        $em->persist($order);
        $em->flush();

        $request->getSession()->remove('cart');

        $this->addFlash('success', 'Commande créée avec succès.');
        return $this->redirectToRoute('account_orders');
    }
}
