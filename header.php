<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> — Библиотека</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <nav aria-label="Основное меню">
                <a href="index.php">Главная</a>
                <a href="readers.php">Читатели</a>
                <a href="books.php">Книги</a>
            </nav>
            <span><?= $phone ?></span>
        </div>
    </header>
    <main class="container">
