<?php

declare(strict_types=1);

/**
 * School Drive public entry page.
 *
 * This is a safe starter landing page for the new public/ document root.
 * The existing root-level PHP pages have not yet been migrated from the
 * old driving-school implementation, so this page intentionally does not
 * include or execute those legacy files.
 */

$configPath = dirname(__DIR__) . '/config/app.php';
$config = is_file($configPath) ? require $configPath : [];
$appName = is_array($config) ? (string) ($config['app']['name'] ?? 'School Drive') : 'School Drive';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="School Drive — платформа учебных материалов, заданий и взаимодействия преподавателей и учащихся.">
    <meta name="theme-color" content="#090a16">
    <title><?= e($appName) ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/app.js" defer></script>
</head>
<body class="sd-app">
    <a class="sd-skip-link" href="#main">Перейти к содержимому</a>

    <header class="sd-header">
        <div class="sd-container sd-header__inner">
            <a class="sd-brand" href="/" aria-label="School Drive — главная">
                <span class="sd-brand__mark" aria-hidden="true">S</span>
                <span>School <strong>Drive</strong></span>
            </a>
            <nav class="sd-nav" aria-label="Основная навигация">
                <a href="#features">Возможности</a>
                <a href="#roles">Роли</a>
                <a href="#status">Статус</a>
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="sd-hero">
            <div class="sd-container sd-hero__grid">
                <div class="sd-hero__content">
                    <span class="sd-eyebrow"><span class="sd-pulse"></span> Учебное пространство</span>
                    <h1>Учебные материалы и задания <span>в одном месте.</span></h1>
                    <p class="sd-lead">
                        School Drive объединяет библиотеку учебных ресурсов,
                        работу преподавателей и выполнение заданий учащимися.
                    </p>
                    <div class="sd-actions">
                        <a class="sd-button sd-button--primary" href="#status">Состояние платформы</a>
                        <a class="sd-button sd-button--secondary" href="#features">Возможности</a>
                    </div>
                    <p class="sd-note">
                        Публичная стартовая страница нового web-root. Кабинеты пользователей
                        будут подключены после переноса текущих PHP-страниц на целевую схему School Drive.
                    </p>
                </div>

                <div class="sd-preview" aria-label="Схематичное представление учебной панели">
                    <div class="sd-preview__top">
                        <span class="sd-window-dots"><i></i><i></i><i></i></span>
                        <span class="sd-preview__label">school-drive / workspace</span>
                        <span class="sd-preview__avatar">SD</span>
                    </div>
                    <div class="sd-preview__body">
                        <aside class="sd-preview__sidebar" aria-hidden="true">
                            <b></b><i></i><i></i><i></i><i></i>
                        </aside>
                        <div class="sd-preview__main">
                            <div class="sd-preview__welcome">
                                <small>LEARNING SPACE</small>
                                <strong>Добро пожаловать</strong>
                                <span>Ваши учебные материалы</span>
                            </div>
                            <div class="sd-preview__stats">
                                <div><small>Материалы</small><b>—</b></div>
                                <div><small>Задания</small><b>—</b></div>
                                <div><small>Работы</small><b>—</b></div>
                            </div>
                            <div class="sd-preview__list">
                                <div class="sd-preview__list-head"><b>Последние ресурсы</b><span>План интерфейса</span></div>
                                <div class="sd-preview__resource"><i class="sd-file sd-file--purple">PDF</i><span><b>Учебный материал</b><small>Представление ресурса</small></span><em>В проекте</em></div>
                                <div class="sd-preview__resource"><i class="sd-file sd-file--blue">DOC</i><span><b>Практическое задание</b><small>Представление задания</small></span><em>В проекте</em></div>
                                <div class="sd-preview__resource"><i class="sd-file sd-file--pink">FILE</i><span><b>Отправленная работа</b><small>Представление результата</small></span><em>В проекте</em></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="sd-section" id="features">
            <div class="sd-container">
                <div class="sd-section__heading">
                    <span class="sd-eyebrow">Платформа</span>
                    <h2>Основные направления</h2>
                    <p>Структура главных функций, соответствующая предметной модели базы данных.</p>
                </div>
                <div class="sd-feature-grid">
                    <article class="sd-card">
                        <span class="sd-card__icon sd-icon--purple">01</span>
                        <h3>Библиотека материалов</h3>
                        <p>Учебные ресурсы, распределённые по предметам и категориям, с файлами и описаниями.</p>
                    </article>
                    <article class="sd-card">
                        <span class="sd-card__icon sd-icon--blue">02</span>
                        <h3>Задания</h3>
                        <p>Публикация преподавателями заданий, сроков выполнения и инструкций.</p>
                    </article>
                    <article class="sd-card">
                        <span class="sd-card__icon sd-icon--pink">03</span>
                        <h3>Отправка работ</h3>
                        <p>Передача выполненных работ учащимися и последующая проверка преподавателем.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="sd-section sd-section--roles" id="roles">
            <div class="sd-container sd-role-layout">
                <div class="sd-section__heading">
                    <span class="sd-eyebrow">Доступ</span>
                    <h2>Три роли пользователей</h2>
                    <p>Разграничение прав должно выполняться на сервере, а не только скрытием элементов интерфейса.</p>
                </div>
                <div class="sd-role-list">
                    <div class="sd-role"><span class="sd-role__mark">A</span><div><b>Администратор</b><small>Пользователи, роли и управление платформой</small></div></div>
                    <div class="sd-role"><span class="sd-role__mark">T</span><div><b>Преподаватель</b><small>Материалы, задания и проверка работ</small></div></div>
                    <div class="sd-role"><span class="sd-role__mark">S</span><div><b>Учащийся</b><small>Просмотр ресурсов и отправка заданий</small></div></div>
                </div>
            </div>
        </section>

        <section class="sd-section" id="status">
            <div class="sd-container">
                <div class="sd-status-panel">
                    <div>
                        <span class="sd-eyebrow">Техническая проверка</span>
                        <h2>Проверка доступности API</h2>
                        <p>Проверяется только health endpoint. Это не тест входа, базы данных или бизнес-функций.</p>
                    </div>
                    <div class="sd-status-box">
                        <span class="sd-status-indicator" data-api-indicator></span>
                        <b data-api-status>Проверка не выполнена</b>
                        <small data-api-detail>GET /api/v1/health</small>
                        <button class="sd-button sd-button--secondary" type="button" data-api-check>Проверить API</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="sd-footer">
        <div class="sd-container sd-footer__inner">
            <span>© <?= date('Y') ?> School Drive</span>
            <span>Учебная платформа · Asia/Dushanbe</span>
        </div>
    </footer>
</body>
</html>
