<?php
require __DIR__ . '/queries.php';
$onlyBorrowed = ($_GET['borrowed'] ?? '') === '1';
$books = getBooks($db, $onlyBorrowed);
$pageTitle = $onlyBorrowed ? 'Взятые книги' : 'Книги';
require __DIR__ . '/header.php';
?>

<h1><?= $pageTitle ?></h1>
<form action="books.php" method="get">
    <?php if ($onlyBorrowed): ?>
        <button type="submit">Показать все книги</button>
    <?php else: ?>
        <button type="submit" name="borrowed" value="1">Показать только взятые</button>
    <?php endif; ?>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Название</th>
                <th scope="col">Год публикации</th>
                <th scope="col">Состояние</th>
                <th scope="col">Фамилия читателя</th>
                <th scope="col">Дата взятия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= (int) $book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= (int) $book['year'] ?></td>
                    <td><?= $book['reader_id'] === null ? 'В наличии' : 'Взята' ?></td>
                    <td><?= htmlspecialchars($book['last_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($book['borrowed_date'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/footer.php'; ?>
