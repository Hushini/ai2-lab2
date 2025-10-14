<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Repository\MeasurementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WeatherController extends AbstractController
{
    #[Route('/weather/{city}', name: 'app_weather_city', requirements: ['city' => '[A-Za-zżźćńółęąśŻŹĆĄŚĘŁÓŃ\-]+'])]
    public function city(
        string $city,
        LocationRepository $locationRepository,
        MeasurementRepository $measurementRepository
    ): Response {
        $location = $locationRepository->findByCityName($city);

        if (!$location) {
            throw $this->createNotFoundException("Nie znaleziono lokalizacji: $city");
        }

        $measurements = $measurementRepository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }
}
