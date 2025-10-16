<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Delle3aController extends AbstractController
{
    #[Route('/delle3a', name: 'app_delle3a')]
    public function index(): Response
    {
        return $this->render('delle3a/index.html.twig', [
            'controller_name' => 'Delle3aController',
        ]);
    }
}
