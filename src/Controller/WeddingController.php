<?php

namespace App\Controller;

use App\Entity\Wedding;
use App\Form\WeddingType;
use App\Repository\WeddingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/wedding')]
final class WeddingController extends AbstractController
{
    #[Route(name: 'app_wedding_index', methods: ['GET'])]
    public function index(WeddingRepository $weddingRepository): Response
    {
        return $this->render('wedding/index.html.twig', [
            'weddings' => $weddingRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_wedding_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $wedding = new Wedding();
        $form = $this->createForm(WeddingType::class, $wedding);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($wedding);
            $entityManager->flush();

            return $this->redirectToRoute('app_wedding_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('wedding/new.html.twig', [
            'wedding' => $wedding,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_wedding_show', methods: ['GET'])]
    public function show(Wedding $wedding): Response
    {
        return $this->render('wedding/show.html.twig', [
            'wedding' => $wedding,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_wedding_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Wedding $wedding, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(WeddingType::class, $wedding);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_wedding_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('wedding/edit.html.twig', [
            'wedding' => $wedding,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_wedding_delete', methods: ['POST'])]
    public function delete(Request $request, Wedding $wedding, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$wedding->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($wedding);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_wedding_index', [], Response::HTTP_SEE_OTHER);
    }
}
