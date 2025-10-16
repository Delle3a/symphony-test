<?php

namespace App\Controller;

use App\Entity\BatimentAdamChebbi;
use App\Form\BatimentAdamChebbiType;
use App\Repository\BatimentAdamChebbiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BatimentAdamChebbiController extends AbstractController
{
    #[Route('/batiment/adam/chebbi', name: 'app_batiment_adam_chebbi')]
    public function index(): Response
    {
        return $this->render('batiment_adam_chebbi/index.html.twig', [
            'controller_name' => 'BatimentAdamChebbiController',
        ]);
    }

    #[Route('/BatimentAdamChebbi/list', name: 'app_BatimentAdamChebbi_list')]
    public function list(BatimentAdamChebbiRepository $batimentadamchebbiRepository): Response
    {
        $batimentadamchebbiDB = $batimentadamchebbiRepository->findAll();
        return $this->render('batiment_adam_chebbi/list.html.twig', [
            'batimentadamchebbi' => $batimentadamchebbiDB,
        ]);
    }

    #[Route('/BatimentAdamChebbi/details/{id}', name: 'app_BatimentAdamChebbi_details')]
    public function details($id, BatimentAdamChebbiRepository $batimentAdamChebbiRepository): Response
    {
        $batimentadamchebbi = $batimentAdamChebbiRepository->find($id);

        return $this->render('batiment_adam_chebbi/details.html.twig', [
            "batiment_adam_chebbi" => $batimentadamchebbi,
            "detail" => "Batimentadamchebbi Details",
        ]);
    }

    #[Route('/batiment_adam_chebbi/add', name: 'app_batiment_adam_chebbi_add')]
    public function addBatimentAdamChebbi(EntityManagerInterface $em): Response
    {
        $batiment_adam_chebbi = new BatimentAdamChebbi();
        $batiment_adam_chebbi->setNom('batiment');
        $batiment_adam_chebbi->setNbEtage(5);
        $batiment_adam_chebbi->setDisponible('oui');
        $em->persist($batiment_adam_chebbi);
        $em->flush();

        dd($batiment_adam_chebbi);
    }

    #[Route('/batiment_adam_chebbi/create', name:'app_batiment_adam_chebbi_create')]
    public function createBatimentAdamChebbi(Request $request, EntityManagerInterface $em): Response
    {
        $batiment_adam_chebbi = new BatimentAdamChebbi();
        $form = $this->createForm(BatimentAdamChebbiType::class, $batiment_adam_chebbi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($batiment_adam_chebbi);
            $em->flush();
            return $this->redirectToRoute('app_BatimentAdamChebbi_list');
        }

        return $this->render('batiment_adam_chebbi/form.html.twig', [
            "title" => "Create BatimentAdamChebbi",
            "form" => $form->createView()
        ]);
    }

    #[Route('/batiment_adam_chebbi/edit/{id}', name:'app_batiment_adam_chebbi_edit')]
    public function editBatimentAdamChebbi($id, EntityManagerInterface $em, BatimentAdamChebbiRepository $batiment_adam_chebbiRepository): Response
    {
        $batiment_adam_chebbi = $batiment_adam_chebbiRepository->find($id);
        $batiment_adam_chebbi->setNbEtage(2);
        $em->flush();
        dd($batiment_adam_chebbi);
    }

    #[Route('/batiment_adam_chebbi/update/{id}', name:'app_batiment_adam_chebbi_update')]
    public function updateBatimentAdamChebbi($id, Request $request, BatimentAdamChebbiRepository $batiment_adam_chebbiRepository, EntityManagerInterface $em): Response
    {
        $batiment_adam_chebbi = $batiment_adam_chebbiRepository->find($id);
        $form = $this->createForm(BatimentAdamChebbiType::class, $batiment_adam_chebbi);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_BatimentAdamChebbi_list');
        }

        return $this->render('batiment_adam_chebbi/form.html.twig', [
            "title" => "Update BatimentAdamChebbi",
            "form" => $form->createView()
        ]);
    }

    #[Route('/batiment_adam_chebbi/delete/{id}', name:'app_batiment_adam_chebbi_delete')]
    public function deleteBatimentAdamChebbi($id, EntityManagerInterface $em, BatimentAdamChebbiRepository $batiment_adam_chebbiRepository): Response
    {
        $batiment_adam_chebbi = $batiment_adam_chebbiRepository->find($id);

        if ($batiment_adam_chebbi) {
            $em->remove($batiment_adam_chebbi);
            $em->flush();
        }
        
        return $this->redirectToRoute('app_BatimentAdamChebbi_list');
    }
}

