<?php

namespace App\Controller;

use App\Entity\Litter;
use App\Form\LitterType;
use App\Repository\LitterRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/litter')]
final class LitterController extends AbstractController
{
    #[Route(name: 'app_litter_index', methods: ['GET'])]
    public function index(LitterRepository $litterRepository): Response
    {
        return $this->render('litter/index.html.twig', [
            'litters' => $litterRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_litter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $litter = new Litter();
        $form = $this->createForm(LitterType::class, $litter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($litter);
            $entityManager->flush();

            return $this->redirectToRoute('app_litter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('litter/new.html.twig', [
            'litter' => $litter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_litter_show', methods: ['GET'])]
    public function show(Litter $litter): Response
    {
        return $this->render('litter/show.html.twig', [
            'litter' => $litter,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_litter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Litter $litter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LitterType::class, $litter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_litter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('litter/edit.html.twig', [
            'litter' => $litter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_litter_delete', methods: ['POST'])]
    public function delete(Request $request, Litter $litter, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$litter->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($litter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_litter_index', [], Response::HTTP_SEE_OTHER);
    }
}
