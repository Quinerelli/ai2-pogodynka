<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends \Symfony\Bundle\FrameworkBundle\Controller\AbstractController
{
    #[\Symfony\Component\Routing\Annotation\Route('/weather/{city}', name: 'app_weather', requirements: ['id' => '\d+'])]
    public function city(
        \App\Repository\LocationRepository $locationRepository,
        \App\Repository\MeasurementRepository $repository,
        string $city,
        ?string $country,
    ): \Symfony\Component\HttpFoundation\Response
    {
        $criteria = ['city' => $city];
        if ($country) {
            $criteria['country'] = $country;
        }

        $location = $locationRepository->findOneBy($criteria);


        if (!$location) {
            throw $this->createNotFoundException('Location not found');
        }

        $measurements = $repository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }
}
