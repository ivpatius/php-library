<?php
require __DIR__ . '/database.php';

function getReaders(PDO $db): array
{
    $sql = 'SELECT id, first_name, last_name FROM readers ORDER BY id';
    return $db->query($sql)->fetchAll();
}

function getBooks(PDO $db, bool $onlyBorrowed): array
{
    $sql = "SELECT books.id, books.title, books.year, books.reader_id,
                   readers.last_name, strftime('%d.%m.%Y', books.borrowed_at) AS borrowed_date
            FROM books
            LEFT JOIN readers ON books.reader_id = readers.id
            WHERE :onlyBorrowed = 0 OR books.reader_id IS NOT NULL
            ORDER BY books.id";

    $statement = $db->prepare($sql);
    $statement->bindValue(':onlyBorrowed', (int) $onlyBorrowed, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}
