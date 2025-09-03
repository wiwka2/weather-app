<?php

namespace App;

use PDO;
use Throwable;

$dbFile = __DIR__ . "/../weather.sqlite";

function dataBaseConnect($dbFile): PDO
{
    return new PDO("sqlite:" . $dbFile);
}

$pdo = dataBaseConnect($dbFile);

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // создаём таблицу, если её ещё нет
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS weather_history (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            city TEXT NOT NULL,
            temp INTEGER NOT NULL,
            desc TEXT NOT NULL,
            icon TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_weather_created_at ON weather_history(created_at DESC);
    ");
} catch (Throwable $e) {
    $error = "Не удалось инициализировать базу данных: " . $e->getMessage();
}

if (!$error) {
    try {
        $history = $pdo
            ->query("SELECT city, temp, desc, icon, created_at FROM weather_history ORDER BY id DESC LIMIT 10")
            ->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $error = "Не удалось получить историю: " . $e->getMessage();
    }
}

function writeToDataBase(PDO $pdo, $weather): void
{
    try {
        $stmt = $pdo->prepare("
                        INSERT INTO weather_history (city, temp, desc, icon, created_at)
                        VALUES (:city, :temp, :desc, :icon, :created_at)
                    ");
        $stmt->execute([
            ":city" => mb_ucfirst($weather["city"]),
            ":temp" => $weather["temp"],
            ":desc" => $weather["desc"],
            ":icon" => $weather["icon"],
            ":created_at" => date("c") // ISO-8601
        ]);
    } catch (Throwable $e) {
        // Не критично для пользователя — просто покажем ошибку внизу
        $error = "Запрос выполнен, но не удалось сохранить историю: " . $e->getMessage();
    }
}