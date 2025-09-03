<?php

namespace App;

use DateTime;
use DateTimeInterface;

$error = null;

require_once  __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/src/api_key.php";
require_once __DIR__ . "/src/WeatherService.php";
require_once __DIR__ . "/src/CoordinatesService.php";
require_once __DIR__ . "/src/DataBaseService.php";
//$apiKey = "your_api_key"; Замените на ваш ключ API OpenWeatherMap

$weather = null;

if (!$error && $_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["city"])) {
    $city = htmlspecialchars($_POST["city"]);
    if ($city) {
        $weather = getWeather($city, $apiKey);
        $desc = mb_ucfirst($weather["desc"]);
        $temp = round($weather["temp"], 1);
        $city = mb_ucfirst($city);
        writeToDataBase($pdo, $weather);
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
    <?php endif;?>
    <?php if (!empty($history)): ?>
    <h2 class="history-title">Последние запросы</h2>
    <table class="history">
        <thead>
        <tr>
            <th>Город</th>
            <th>Погода</th>
            <th>Темп.</th>
            <th>Когда</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($history as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row["city"]) ?></td>
                <td>
                    <img src="<?= htmlspecialchars($row["icon"]) ?>" alt="" width="28" height="28" style="vertical-align:middle">
                    <span><?= htmlspecialchars(mb_ucfirst($row["desc"])) ?></span>
                </td>
                <td><?= (int)$row["temp"] ?> °C</td>
                <td>
                    <?php
                    // Красиво форматируем ISO дату в локальный вид
                    $dt = DateTime::createFromFormat(DateTimeInterface::ATOM, $row["created_at"]);
                    echo $dt ? htmlspecialchars($dt->format("d.m.Y H:i")) : htmlspecialchars($row["created_at"]);
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
</body>
</html>