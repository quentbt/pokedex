<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\TypePokemon;

class TypePokemonController extends AbstractController
{
    #[Route('/type/pokemon', name: 'app_type_pokemon')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $typeRepo = $doctrine->getRepository(TypePokemon::class);

        $types = $typeRepo->findAll();

        return $this->render('type_pokemon/index.html.twig', [
            'types' => $types,
        ]);
    }
}
