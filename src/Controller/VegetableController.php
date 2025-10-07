<?php

namespace App\Controller;

use App\Entity\Vegetable;
use App\Form\VegetableType;
use App\Repository\CategoryRepository;
use App\Repository\VegetableRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api')]
final class VegetableController extends AbstractController
{
    #[Route('/vegetables',name: 'app_vegetable_index', methods: ['GET'])]
    public function index(VegetableRepository $vegetableRepository): Response
    {
        $vegetables = $vegetableRepository->findAll();
        if(!$vegetables){
            return $this->json('Aucun Légumes crée pour le moment', Response::HTTP_OK);
        }
        return $this->json($vegetables, Response::HTTP_OK, [], ['groups' => 'vegetable']);
    }

    #[Route('/vegetable/new/{idCategory}', name: 'app_vegetable_new', methods: ['GET', 'POST'])]
    public function new(VegetableRepository $vegetableRepository ,CategoryRepository $categoryRepository, Request $request, $idCategory, EntityManagerInterface $entityManager, SerializerInterface $serializer): Response
    {
        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Category non existente', Response::HTTP_NOT_FOUND);
        }


        $vegetable = $serializer->deserialize($request->getContent(), Vegetable::class, 'json');
        $existingVegetable = $vegetableRepository->findOneBy(['name' => $vegetable->getName()]);
        if($existingVegetable){
            return $this->json('Légume déjà existant', Response::HTTP_CONFLICT);
        }
        $vegetable->setCategory($category);
        $entityManager->persist($vegetable);
        $entityManager->flush();

        return $this->json($vegetable, Response::HTTP_CREATED, [], ['groups' => 'vegetable']);
    }

    #[Route('/vegetable/{id}', name: 'app_vegetable_show', methods: ['GET'])]
    public function show(Vegetable $vegetable): Response
    {
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }
        return $this->json($vegetable, Response::HTTP_OK, [], ['groups' => 'vegetable']);
    }


    #[Route('/vegetable/edit/{id}/{idCategory}', name: 'app_vegetable_edit', methods: ['GET', 'POST'])]
    public function edit(VegetableRepository $vegetableRepository ,CategoryRepository $categoryRepository ,$idCategory, SerializerInterface $serializer ,Request $request, Vegetable $vegetable, EntityManagerInterface $entityManager): Response
    {
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }

        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Category non existante', Response::HTTP_NOT_FOUND);
        }
        $vegetable = $serializer->deserialize($request->getContent(), Vegetable::class, 'json', ['object_to_populate' => $vegetable]);

        $existingVegetable = $vegetableRepository->findOneBy(['name' => $vegetable->getName()]);
        if ($existingVegetable && $existingVegetable->getId() !== $vegetable->getId()) {
            return $this->json('Légume existe déjà', Response::HTTP_CONFLICT);
        }

        $vegetable->setCategory($category);

        $entityManager->persist($vegetable);
        $entityManager->flush();
        return $this->json($vegetable, Response::HTTP_OK, [], ['groups' => 'vegetable']);

    }

    #[Route('/vegetable/delete/{id}', name: 'app_vegetable_delete', methods: ['POST', 'DELETE'])]
    public function delete( Vegetable $vegetable, EntityManagerInterface $entityManager): Response
    {
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }
        $entityManager->remove($vegetable);
        $entityManager->flush();
        return $this->json('fruit supprimé', Response::HTTP_OK);
    }

    // à voir avec Pierre
//    #[Route('/vegetable/delete/{id}', name: 'app_vegetable_delete', methods: ['DELETE'])]
//    public function delete(int $id, VegetableRepository $vegetableRepository, EntityManagerInterface $entityManager): Response
//    {
//        $vegetable = $vegetableRepository->find($id);
//
//        if (!$vegetable) {
//            return $this->json(['message' => 'Légume non existant'], Response::HTTP_NOT_FOUND);
//        }
//
//        $entityManager->remove($vegetable);
//        $entityManager->flush();
//
//        return $this->json(['message' => 'Légume supprimé avec succès'], Response::HTTP_OK);
//    }

}
