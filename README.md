# СнабПро · кабинет покупателя

[Открыть заявку №853933](https://rusobah.github.io/client-cabinet/) · [Сборки и тесты](https://github.com/RusoBah/client-cabinet/actions)

Покупатель сравнивает свою заявку с предложением поставщика, проверяет цены и сроки отгрузки, скачивает PDF. Все реквизиты вымышлены. Учебный счёт не предназначен для оплаты.

## Как проверить за минуту

1. В исходном состоянии подобраны 9 из 10 позиций на **131 786 ₽**. Нажмите «В подборе». Тройник DN160/110 45° пока без цены. Итог по всей заявке сохраняется при фильтрации.
2. Скачайте счёт DEMO-853933. В документ вошли только девять оценённых позиций. Нажмите название организации в шапке, чтобы перейти к реквизитам.
3. Переключите «Демо» на ранние этапы и затем на «Предложение готово». Обновление страницы вернёт исходное состояние.

## Сценарий

| Этап | Что изменилось | Действие покупателя |
|---|---|---|
| Заявка принята | Компания зарегистрировала исходный список | Проверить состав |
| Подбор товаров | Менеджер запросил цены и сроки у поставщиков | Дождаться предложений |
| Частично подобрано | Появились цены и предварительный счёт, остаётся открытая строка | Сверить товары и скачать PDF |
| Предложение готово | По каждой строке есть решение | Проверить окончательный состав |

В последнем демосценарии поставщики не нашли тройник. Это смоделированный исход. Состав PDF сохраняется. Обработка и оплата независимы. Статус «Не оплачен» относится к счёту, скачивание документа его не меняет.

## Запуск в Docker

Нужны Git, Docker с Linux-контейнерами и Compose v2 с поддержкой `--wait`. Первый запуск требует доступа к реестрам пакетов и свободного порта 8081. Выполняйте из PowerShell.

```powershell
git clone https://github.com/RusoBah/client-cabinet.git
Set-Location client-cabinet
Copy-Item backend/.env.example backend/.env
docker compose build app
docker compose up -d --wait db
docker compose run --rm --no-deps app composer install --prefer-dist --no-interaction
docker compose run --rm --no-deps app php artisan key:generate
docker compose run --rm --no-deps app php artisan migrate --seed
docker compose run --rm node npm ci
docker compose run --rm node npm run build
docker compose up -d app
```

[Кабинет](http://127.0.0.1:8081/) · [JSON заявки](http://127.0.0.1:8081/api/orders/853933) · [PDF](http://127.0.0.1:8081/api/orders/853933/invoices/DEMO-853933/download)

Остановка — `docker compose down`. Для повторного запуска используйте `docker compose up -d`. Том MySQL сохраняется. После правок Vue повторите сборку фронтенда. Сидер обновляет учебные записи и PDF при каждом запуске.

## Устройство приложения

- PHP 8.5 и Laravel 13.46.0. Маршрут находит заявку по номеру. Eloquent загружает позиции в порядке исходных строк. Контроллер отдаёт последний добавленный счёт и проверяет его принадлежность заявке при скачивании. Неизвестный номер или отсутствующий файл дают HTTP 404.
- MySQL 8.4. Для позиции уникальна пара `order_id, position`. Цены хранятся в целых копейках, неизвестная цена — NULL. API умножает количество на цену и суммирует оценённые строки. Сумма выпущенного счёта хранится отдельно от изменяемого предложения.
- Vue 3 и Vite. Компоненты отвечают за статус, позиции, реквизиты и PDF. Фильтры и демосценарии работают в браузере без изменения базы. На узком экране таблица превращается в карточки. Визуальный ориентир — [Orchid](https://orchid.software/en/docs/).

```mermaid
erDiagram
    orders ||--o{ order_items : contains
    orders ||--o{ invoices : has
    orders {
        bigint id PK
        varchar number UK
        varchar processing_status
        char currency
        varchar payer_name
        varchar payer_inn
        varchar payer_kpp
        text payer_address
        varchar payer_email
    }
    order_items {
        bigint id PK
        bigint order_id FK
        int position
        varchar client_name
        varchar supplier_name
        varchar supplier_sku
        int quantity
        varchar unit
        bigint unit_price_kopecks
        varchar shipping_eta
        varchar status
    }
    invoices {
        bigint id PK
        bigint order_id FK
        varchar number UK
        bigint total_kopecks
        char currency
        varchar payment_status
        varchar pdf_path
    }
```

## Проверки и публикация

Запустите `docker compose exec app php artisan test`. PHPUnit использует SQLite в памяти и подменяет файловый диск для тестов счетов. Проверяются страница, данные заявки, расчёты, 404, принадлежность счёта и байты PDF.

1. В Settings → Pages выберите GitHub Actions. Включите Actions для репозитория.
2. Слейте рабочую ветку в `demo` и отправьте её на GitHub. [Workflow](.github/workflows/release.yml) поднимает чистую MySQL, применяет миграции, запускает сидер, собирает фронтенд и выполняет тесты.
3. После успешной проверки слейте `demo` в `main` и отправьте `main`. CI повторит проверку и опубликует каталог `dist`. Для повторной публикации выберите Actions → Test and publish → Run workflow → main.
4. Откройте ссылку из шага deploy в приватном окне и проверьте фильтры и PDF.

На GitHub Pages работает статическая версия того же интерфейса. [Скрипт экспорта](scripts/export-demo.mjs) получает HTML, JSON и PDF от запущенного Laravel, проверяет суммы и сравнивает PDF с оригиналом. На хостинге PHP и MySQL не запускаются. Изменения данных попадают в демо при следующей публикации. Для локального экспорта из корня нужен Node.js 24, запущенное приложение и свободное имя каталога dist. Команда — `node scripts/export-demo.mjs`.

## Ограничения

Демо рассчитано на одну учебную заявку без авторизации, платежей и обмена с учётной системой. Для работы с реальными заказами нужны авторизация, проверка доступа к организации через Laravel Policies, закрытое хранилище документов и защищённые параметры окружения. Публичный экспорт предназначен только для учебных данных.

OpenAI Codex использовался при проектировании, написании и разборе кода, настройке Docker, тестировании и подготовке публикации.
