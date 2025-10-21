<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherService
{
    public function __construct(private HttpClientInterface $client) {}

    public function getWeather(string $city): ?string
    {
        $apiKey = $_ENV['OPENWEATHER_API_KEY'];
        $response = $this->client->request(
            'GET',
            "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&lang=fr&units=metric"
        );

        $data = $response->toArray();
        return $data['weather'][0]['main'] ?? null; // ex: "Rain", "Clear", "Snow"
    }
}
