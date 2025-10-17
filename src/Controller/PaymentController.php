<?php

namespace App\Controller;

use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class PaymentController extends AbstractController
{
    #[Route('/payment', name: 'payment', methods: ['GET'])]
    public function index(): Response
    {
        if(!$this->getUser()){
            return $this->json(['error' => 'Non autorisé'], 401);        }
        return $this->render('payment/index.html.twig', [
            'stripe_public_key' => $_ENV['STRIPE_PUBLIC_KEY'],
        ]);
    }


    #[Route('/checkout', name: 'checkout', methods: ['POST'])]
    public function checkout(StripeService $stripeService): Response
    {
        $items = [
            [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'T-shirt',
                    ],
                    'unit_amount' => 2000,
                ],
                'quantity' => 1,
            ],
        ];

        $session = $stripeService->createCheckoutSession($items, 'success_url', 'cancel_url');

        return $this->json(['id' => $session->id]);
    }

    #[Route('/success-url', name: 'success_url')]
    public function successUrl(EntityManagerInterface $manager, Request $request): Response
    {

        $user = $this->getUser();

        if ($user) {
            $user->setRoles(['ROLE_PREMIUM']);
            $manager->flush();

            return $this->json([
                'email' => $user->getEmail(),
                'roles' => $user->getRoles()
            ]);
        }

        return $this->json(['error' => 'Non autorisé'], 401);}

    #[Route('/cancel-url', name: 'cancel_url')]
    public function cancelUrl(): Response
    {
        return $this->render('payment/cancel.html.twig');
    }
}
