<?php

namespace App\Controller;

use App\Entity\Jersey; 
use App\Repository\JerseyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JerseyController extends AbstractController
{
    #[Route('/jerseys', name: 'app_home')]
    public function index(JerseyRepository $JerseyRepository): Response
    {     $jerseys = $JerseyRepository->findAll();

        return $this->render('jersey/index.html.twig', [
            
            'jerseys' => $jerseys
        ]);
    }

       #[Route('/jersey/{id}', name: 'app_jersey_show')]
    public function show(Jersey $jersey): Response
    {
        return $this->render('jersey/show.html.twig', [
            'jersey' => $jersey,
        ]);

       
    } 
}
