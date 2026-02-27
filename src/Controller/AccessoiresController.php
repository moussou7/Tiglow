<?php

namespace App\Controller;

use App\Repository\ProduitsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccessoiresController extends AbstractController
{
    #[Route('/accessoires', name: 'app_accessoires')]
    public function index(ProduitsRepository $produitsRepository): Response
    {
        $produits = $produitsRepository->findBy(['categorie' => 'accessoires']);

        return $this->render('accessoires/index.html.twig', [
            'produits' => $produits,
        ]);
    }
}