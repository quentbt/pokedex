<?php

namespace App\Controller;

use App\Entity\Pokemon;
use App\Service\WeatherService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PokemonController extends AbstractController
{
    #[Route('/pokemons', name: 'app_pokemons')]
    public function index(
        WeatherService $weatherService,
        ManagerRegistry $doctrine,
    ): Response {
        $pokemons = $doctrine->getRepository(Pokemon::class)->findAll();

        $data = [];

        foreach ($pokemons as $pokemon) {
            foreach ($pokemon->getLocalisations() as $loc) {

                $meteo = $weatherService->getWeather($loc->getNom());

                $attaque = $pokemon->getAttaque();

                foreach ($pokemon->getTypes() as $type) {
                    $typeNom = $type->getNom();

                    if ($typeNom === 'Feu' && $meteo === 'Rain') {
                        $attaque -= 2;
                    } elseif ($typeNom === "Eau" && $meteo === 'Rain') {
                        $attaque += 2;
                    }
                }

                $data[] = [
                    'nom' => $pokemon->getNom(),
                    'types' => implode(', ', $pokemon->getTypes()->map(fn($t) => $t->getNom())->toArray()),
                    'ville' => $loc->getNom(),
                    'meteo' => $meteo,
                    'attaque' => $attaque,
                ];
            }
        }

        return $this->render('pokemon/index.html.twig', [
            'pokemons' => $data
        ]);
    }
}
