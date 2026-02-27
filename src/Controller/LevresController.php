<?php

namespace App\Controller;

use App\Repository\ProduitsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LevresController extends AbstractController
{
    #[Route('/levres', name: 'app_levres')]
    public function index(ProduitsRepository $produitsRepository): Response
    {
        $produits = $produitsRepository->findBy(['categorie' => 'levres']);

        return $this->render('levres/index.html.twig', [
            'produits' => $produits,
        ]);
    }
}