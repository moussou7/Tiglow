<?php

namespace App\Controller;

use App\Entity\Panier;
use App\Entity\PanierItem;
use App\Repository\ProduitsRepository;
use App\Repository\PanierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PanierController extends AbstractController
{
    #[Route('/panier', name: 'app_panier')]
    public function index(PanierRepository $panierRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $panier = $panierRepository->findOneBy(['utilisateur' => $user]);

        return $this->render('panier/index.html.twig', [
            'panier' => $panier,
        ]);
    }

    #[Route('/panier/ajouter/{id}', name: 'app_panier_ajouter')]
    public function ajouter(int $id, ProduitsRepository $produitsRepository, PanierRepository $panierRepository, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $produit = $produitsRepository->find($id);
        $panier = $panierRepository->findOneBy(['utilisateur' => $user]);

        if (!$panier) {
            $panier = new Panier();
            $panier->setUtilisateur($user);
            $panier->setCreateAt(new \DateTime());
            $em->persist($panier);
        }

        // Vérifier si le produit est déjà dans le panier
        foreach ($panier->getItems() as $item) {
            if ($item->getProduit()->getId() === $produit->getId()) {
                $item->setQuantite($item->getQuantite() + 1);
                $em->flush();
                return $this->redirectToRoute('app_panier');
            }
        }

        $item = new PanierItem();
        $item->setProduit($produit);
        $item->setPanier($panier);
        $item->setQuantite(1);
        $em->persist($item);
        $em->flush();

        return $this->redirectToRoute('app_panier');
    }

    #[Route('/panier/supprimer/{id}', name: 'app_panier_supprimer')]
    public function supprimer(int $id, EntityManagerInterface $em, PanierRepository $panierRepository): Response
    {
        $user = $this->getUser();
        $panier = $panierRepository->findOneBy(['utilisateur' => $user]);

        foreach ($panier->getItems() as $item) {
            if ($item->getId() === $id) {
                $em->remove($item);
                $em->flush();
                break;
            }
        }

        return $this->redirectToRoute('app_panier');
    }
}