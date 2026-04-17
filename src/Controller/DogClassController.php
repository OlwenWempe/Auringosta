<?php

namespace App\Controller;

use App\Entity\DogClass;
use App\Form\DogClassType;
use App\Repository\DogClassRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/dog/class')]
final class DogClassController extends AbstractController
{
    #[Route(name: 'app_dog_class_index', methods: ['GET'])]
    public function index(DogClassRepository $dogClassRepository): Response
    {
        return $this->render('dog_class/index.html.twig', [
            'dog_classes' => $dogClassRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_dog_class_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $dogClass = new DogClass();
        $form = $this->createForm(DogClassType::class, $dogClass);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($dogClass);
            $entityManager->flush();

            return $this->redirectToRoute('app_dog_class_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('dog_class/new.html.twig', [
            'dog_class' => $dogClass,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_dog_class_show', methods: ['GET'])]
    public function show(DogClass $dogClass): Response
    {
        return $this->render('dog_class/show.html.twig', [
            'dog_class' => $dogClass,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_dog_class_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DogClass $dogClass, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DogClassType::class, $dogClass);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_dog_class_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('dog_class/edit.html.twig', [
            'dog_class' => $dogClass,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_dog_class_delete', methods: ['POST'])]
    public function delete(Request $request, DogClass $dogClass, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$dogClass->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($dogClass);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_dog_class_index', [], Response::HTTP_SEE_OTHER);
    }
}
