<?php

namespace App;

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/api_key.php";

/**
 * Get city coordinates based on its name via OpenWeatherMap Geocoding API.
 *
 * @param string $city City name.
 * @param string $apiKey API Key for OpenWeatherMap.
 * @return array Array with latitude and longitude of the city or blank array if it's not found.
 */
function getCoordinates(String $city,String $apiKey): array {
    $url = "https://api.openweathermap.org/geo/1.0/direct?q=" . urlencode($city) . "&appid=" . $apiKey;
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    if (empty($data)) {
        return [];
    }
    return ["lat" => $data[0]["lat"], "lon" => $data[0]["lon"]];
}