<?php

namespace App;

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/api_key.php";
require_once __DIR__ . "/CoordinatesService.php";

/**
 * Returns current weather for presented city.
 *
 * @param string $city City name.
 * @param string $apiKey API Key for OpenWeatherMap.
 * @return array Weather data array.
 */
function getWeather(String $city,String $apiKey): array {
    $coordinates = getCoordinates($city, $apiKey);
    $url = "https://api.openweathermap.org/data/2.5/weather?lat={$coordinates["lat"]}&lon={$coordinates["lon"]}&units=metric&appid=$apiKey&lang=ru";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    return [
        "city" => $city,
        "temp" => $data["main"]["temp"],
        "humidity" => $data["main"]["humidity"],
        "desc" => $data["weather"][0]["description"],
        "icon" => "https://openweathermap.org/img/wn/" . $data["weather"][0]["icon"] . "@2x.png",
    ];
}
