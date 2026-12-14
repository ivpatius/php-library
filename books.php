<?php
$onlyBorrowed = ($_GET['borrowed'] ?? '') === '1';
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
            <tr><td>1</td><td>Маленький принц</td><td>1943</td><td>Взята</td><td>Иванова</td><td>08.12.2026</td></tr>
            <?php if (!$onlyBorrowed): ?>
                <tr><td>2</td><td>Капитанская дочка</td><td>1836</td><td>В наличии</td><td>—</td><td>—</td></tr>
            <?php endif; ?>
            <tr><td>3</td><td>Два капитана</td><td>1944</td><td>Взята</td><td>Петров</td><td>10.12.2026</td></tr>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/footer.php'; ?>
