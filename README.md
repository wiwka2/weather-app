# Weather App (PHP)

Небольшое приложение на PHP для получения погоды из [OpenWeatherMap API](https://openweathermap.org/api).

## Стек
- PHP 8.x
- OpenWeatherMap API
- SQLite для хранения истории

## Запуск
1. Склонируйте репозиторий.
2. Получите API-ключ на openweathermap.org и укажите его в `index.php` для теста или конфиг файл для большей безопасности.
3. Запустите встроенный сервер:
   ```bash
   php -S localhost:8000
