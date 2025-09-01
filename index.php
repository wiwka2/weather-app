<?php

namespace App;

require_once  __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/src/api_key.php";
require_once __DIR__ . "/src/WeatherService.php";
require_once __DIR__ . "/src/CoordinatesService.php";
//$apiKey = "your_api_key"; Замените на ваш ключ API OpenWeatherMap

$weather = null;
$error = null;


if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["city"])) {
    $city = htmlspecialchars($_POST["city"]);
    if ($city) {
        $weather = getWeather($city, $apiKey);
        $desc = mb_ucfirst($weather["desc"]);
        $temp = round($weather["temp"], 1);
        $city = mb_ucfirst($city);
        if (!$weather) {
            $error = "Не удалось получить данные о погоде.";
        }
    } else {
        $error = "Город не найден.";
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Погода</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
    <h1>Проверить погоду</h1>
    <form method="post">
        <label>
            <input type="text" name="city" placeholder="Введите город" required>
        </label>
        <button type="submit">Показать</button>
    </form>

    <?php if ($weather): ?>

        <div class="weather">
            <h2><?= htmlspecialchars($city) ?></h2>
            <p><img src="<?= $weather["icon"] ?>" alt=""> <?= $desc ?></p>
            <p>Температура: <?= $temp ?> °C</p>
            <p>Влажность: <?= $weather["humidity"] ?> %</p>
        </div>
    <?php elseif ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
</body>
</html>