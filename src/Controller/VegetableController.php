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
        $user = $this->getUser();

        if (!$user || !in_array('ROLE_PREMIUM', $user->getRoles())) {
            return $this->json(['error' => 'Accès réservé aux utilisateurs premium'], Response::HTTP_FORBIDDEN);
        }
        $vegetables = $vegetableRepository->findAll();
        if(!$vegetables){
            return $this->json('Aucun Légumes crée pour le moment', Response::HTTP_OK);
        }
        return $this->json($vegetables, Response::HTTP_OK, [], ['groups' => 'vegetable']);
    }

    #[Route('/vegetable/new/{idCategory}', name: 'app_vegetable_new', methods: ['GET', 'POST'])]
    public function new(VegetableRepository $vegetableRepository ,CategoryRepository $categoryRepository, Request $request, $idCategory, EntityManagerInterface $entityManager, SerializerInterface $serializer): Response
    {
        if(!$this->getUser()|| !in_array('ROLE_ADMIN',$this->getUser()->getRoles())){
            return $this->json('Personne non autorisée, vous devez avoir le Role Admin pour faire cela', Response::HTTP_UNAUTHORIZED);
        }

        $vegetable = $serializer->deserialize($request->getContent(), Vegetable::class, 'json');

        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Category non existente', Response::HTTP_NOT_FOUND);
        }

        $existingVegetable = $vegetableRepository->findOneBy(['name' => $vegetable->getName()]);
        if($existingVegetable){
            return $this->json('Légume déjà existant', Response::HTTP_CONFLICT);
        }
        $vegetable->setCategory($category);
        $vegetable->setOfProfile($this->getUser()->getProfile());
        $entityManager->persist($vegetable);
        $entityManager->flush();

        return $this->json($vegetable, Response::HTTP_CREATED, [], ['groups' => 'vegetable']);
    }

    #[Route('/vegetable/{id}', name: 'app_vegetable_show', methods: ['GET'])]
    public function show(Vegetable $vegetable): Response
    {
        if(!$this->getUser()){
            return $this->json('Personne non autorisée, vous devez avoir le Role Admin pour faire cela', Response::HTTP_UNAUTHORIZED);
        }
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }
        return $this->json($vegetable, Response::HTTP_OK, [], ['groups' => 'vegetable']);
    }


    #[Route('/vegetable/edit/{id}/{idCategory}', name: 'app_vegetable_edit', methods: ['GET', 'POST'])]
    public function edit(VegetableRepository $vegetableRepository ,CategoryRepository $categoryRepository ,$idCategory, SerializerInterface $serializer ,Request $request, Vegetable $vegetable, EntityManagerInterface $entityManager): Response
    {
        if(!$this->getUser()|| !in_array('ROLE_ADMIN',$this->getUser()->getRoles())){
            return $this->json('Personne non autorisée, vous devez avoir le Role Admin pour faire cela', Response::HTTP_UNAUTHORIZED);
        }
        $vegetable = $serializer->deserialize($request->getContent(), Vegetable::class, 'json', ['object_to_populate' => $vegetable]);
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }

        if($this->getUser()->getProfile()->getId() != $vegetable->getOfProfile()->getId()){
            return $this->json("vous ne pouvez pas edit ce légume, car ce nest pas vous qui l'avez crée", Response::HTTP_UNAUTHORIZED);

        }

        $category = $categoryRepository->find($idCategory);
        if(!$category){
            return $this->json('Category non existante', Response::HTTP_NOT_FOUND);
        }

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
        if(!$this->getUser()|| !in_array('ROLE_ADMIN',$this->getUser()->getRoles())){
            return $this->json('Personne non autorisée, vous devez avoir le Role Admin pour faire cela', Response::HTTP_UNAUTHORIZED);
        }

        if($this->getUser()->getProfile()->getId() != $vegetable->getOfProfile()->getId()){
            return $this->json("vous ne pouvez pas delete ce légume, car ce nest pas vous qui l'avez crée", Response::HTTP_UNAUTHORIZED);

        }
        if(!$vegetable){
            return $this->json('Vegetable non existant', Response::HTTP_NOT_FOUND);
        }
        $entityManager->remove($vegetable);
        $entityManager->flush();
        return $this->json('fruit supprimé', Response::HTTP_OK);
    }



}
