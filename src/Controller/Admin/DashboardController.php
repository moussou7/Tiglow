<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\Produits;
use App\Entity\Address;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
// use Symfony\Component\Routing\Annotation\Route;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Routing\Attribute\Route;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;

class DashboardController extends AbstractDashboardController
{
    private AdminUrlGenerator $adminUrlGenerator;
    public function __construct (AdminUrlGenerator $adminUrlGenerator)
        {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        //return parent::index();
        $url=$this->adminUrlGenerator
        ->setController(UserCrudController::class)
        ->generateUrl();
        return $this->redirect($url);

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // 1.1) If you have enabled the "pretty URLs" feature:
        // return $this->redirectToRoute('admin_user_index');
        //
        // 1.2) Same example but using the "ugly URLs" that were used in previous EasyAdmin versions:
        // $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        // return $this->redirect($adminUrlGenerator->setController(OneOfYourCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Myappweb');
    }

    public function configureMenuItems(): iterable
    {
        // yield MenuItem::linkToCrud('Dashboard', 'fa fa-home');
        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
        yield MenuItem::section('Mediatheque');
        yield MenuItem::subMenu('Utilasateurs','fas fa-user-tie', User::class)
            ->setSubItems([
                MenuItem::linkToCrud('Ajouter','fas fa-plus', User::class)
                ->setAction(Crud::PAGE_NEW),
                MenuItem::linkToCrud('Visualiser','fas fa-eye', User::class)
            ]);
        yield MenuItem::subMenu('Produits','fab fa-elementor',Produits::class)
            ->setSubItems([
            MenuItem::linkToCrud('Ajouter','fas fa-plus', Produits::class)
                  ->setAction(Crud::PAGE_NEW),
            MenuItem::LinkToCrud('Visualiser','fas fa-eye', Produits::class)
        ]);
        yield MenuItem::subMenu('Adresses','fas fa-address-book', Address::class)
            ->setSubItems([
                MenuItem::linkToCrud('Ajouter','fas fa-plus', Address::class)
                ->setAction(Crud::PAGE_NEW),
                MenuItem::linkToCrud('Visualiser','fas fa-eye', Address::class)
            ]);
    }
}
