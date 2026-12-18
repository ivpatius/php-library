<?php
$db = new PDO('sqlite:' . __DIR__ . '/library.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');

// При первом запуске создаём таблицы и загружаем данные.
$table = $db->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'books'");
if (!$table->fetchColumn()) {
    $db->exec(file_get_contents(__DIR__ . '/library.sql'));
}
