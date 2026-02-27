<?php

 

namespace App\Controller\Admin;

 

use App\Entity\Produits;

use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;

use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;

use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;

use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;

use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;

 

class ProduitsCrudController extends AbstractCrudController

{

    public static function getEntityFqcn(): string

    {

        return Produits::class;

    }

    public function configureFields(string $pageNom): iterable

    {

        return [

            TextField::new('Nom'),

            TextField::new('categorie'),
            
            SlugField::new('slug')->setTargetFieldName('Nom'),

            TextareaField::new('description'),

            MoneyField::new('Prix')->setCurrency('EUR'),

            IntegerField::new('Stock'),

            ImageField::new('image')

                ->setBasePath('assets/images/produits/')

                ->setUploadDir('public/assets/images/produits/')

                ->setUploadedFileNamePattern('[randomhash].[extension]')

                ->setRequired(false)

            ,
        ];

    }

    /*

    public function configureFields(string $pageName): iterable

    {

        return [

            IdField::new('id'),

            TextField::new('title'),

            TextEditorField::new('description'),

        ];

    }

    */

}

 


