<?php

namespace App\Controller;

use App\Entity\Jersey;
use App\Repository\JerseyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(SessionInterface $session, JerseyRepository $jerseyRepository): Response
    {
        $cart = $session->get('cart', []);

        $products = [];
        $total = 0; 

        foreach ($cart as $id => $quantity) {
            $jersey = $jerseyRepository->find($id);
            if ($jersey) {
                $products[] = [
                    'product' => $jersey,
                    'quantity' => $quantity,
                    'subtotal' => $jersey->getPrice() * $quantity,
                ];
                $total += $jersey->getPrice() * $quantity;
            }
        }

        return $this->render('cart/index.html.twig', [
            'products' => $products,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add')]
    public function add(Jersey $jersey, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        $id = $jersey->getId();

        if (!empty($cart[$id])) {
            $cart[$id]++;
        } else {
            $cart[$id] = 1;
        }

        $session->set('cart', $cart);

        $this->addFlash('success', $jersey->getName().' a été ajouté au panier.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(Jersey $jersey, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        $id = $jersey->getId();

        if (!empty($cart[$id])) {
            unset($cart[$id]);
            $session->set('cart', $cart);
            $this->addFlash('success', $jersey->getName().' a été retiré du panier.');
        }

        return $this->redirectToRoute('app_cart');
    }
}
