<?php

namespace App\Controller;

use App\Entity\Fruit;
use App\Form\FruitType;
use App\Repository\CategoryRepository;
use App\Repository\FruitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class FruitController extends AbstractController
{
    #[Route('/fruits',name: 'app_fruit_index', methods: ['GET'])]
    public function index(FruitRepository $fruitRepository): Response
    {
        $fruits = $fruitRepository->findAll();
        if(!$fruits){
            return $this->json('Aucun fruit crée pour le moment', Response::HTTP_OK);
        }
        return $this->json($fruits, Response::HTTP_OK, [], ['groups' => 'fruits']);
    }

    #[Route('/api/fruit/new/{idCategory}', name: 'app_fruit_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        CategoryRepository $categoryRepository,
        $idCategory,
        FruitRepository $fruitRepository
    ): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Utilisateur non authentifié'], Response::HTTP_UNAUTHORIZED);
        }
        $fruit = $serializer->deserialize($request->getContent(), Fruit::class, 'json');

        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Categorie non existente', Response::HTTP_NOT_FOUND);
        }

        $existingFruit = $fruitRepository->findOneBy(['name' => $fruit->getName()]);
        if($existingFruit){
            return $this->json('Le fruit existe déja', Response::HTTP_CONFLICT);
        }

        $fruit->setCategory($category);
        $fruit->setOfProfile($user->getProfile());
        $entityManager->persist($fruit);
        $entityManager->flush();

        return $this->json($fruit, Response::HTTP_CREATED, [], ['groups' => 'fruits']);
    }



    #[Route('/fruit/{id}', name: 'app_fruit_show', methods: ['GET'])]
    public function show(Fruit $fruit): Response
    {
        return $this->json($fruit, Response::HTTP_OK, [], ['groups' => 'fruits']);
    }

    ////a voir


    #[Route('/api/fruit/edit/{id}/{idCategory}', name: 'app_fruit_edit', methods: ['PATCH', 'POST'])]
    public function edit(FruitRepository $fruitRepository ,Fruit $fruit, $idCategory,Request $request, CategoryRepository $categoryRepository, SerializerInterface $serializer, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Utilisateur non authentifié'], Response::HTTP_UNAUTHORIZED);
        }
        if($user->getProfile()->getId() != $fruit->getOfProfile()->getId()){
            return $this->json("vous ne pouvez pas edit ce fruit, car ce nest pas vous qui l'avez crée", Response::HTTP_UNAUTHORIZED);

        }


        if(!$fruit){
            return $this->json('Fruit non trouvé',Response::HTTP_NOT_FOUND);
        }

        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Categorie non existente', 403);
        }

        $fruit = $serializer->deserialize(
            $request->getContent(),
            Fruit::class,
            'json',
            ['object_to_populate' => $fruit] // si on met pas ca, ca crée un autre fruit
        );
        $existingFruit = $fruitRepository->findOneBy(['name' => $fruit->getName()]);
        if ($existingFruit && $existingFruit->getId() !== $fruit->getId()) {
            return $this->json('Légume existe déjà', Response::HTTP_CONFLICT);
        }
        $fruit->setCategory($category);


        $entityManager->persist($fruit);

        $entityManager->flush();
        return $this->json($fruit, Response::HTTP_OK, [], ['groups' => 'fruits']);
    }


    #[Route('/api/fruit/delete/{id}', name: 'app_fruit_delete', methods: ['DELETE'])]
    public function delete( Fruit $fruit, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Utilisateur non authentifié'], Response::HTTP_UNAUTHORIZED);
        }
        if($user->getProfile()->getId() != $fruit->getOfProfile()->getId()){
            return $this->json("vous ne pouvez pas delete ce fruit, car ce nest pas vous qui l'avez crée", Response::HTTP_UNAUTHORIZED);

        }


        if(!$fruit){
            return $this->json('Fruit non existent', Response::HTTP_NOT_FOUND);
        }
        $entityManager->remove($fruit);
        $entityManager->flush();

        return $this->json("fruit supprimé", Response::HTTP_OK);

    }
}
