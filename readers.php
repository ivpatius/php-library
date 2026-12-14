<?php
$pageTitle = 'Читатели';
require __DIR__ . '/header.php';
?>

<h1>Читатели</h1>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Имя</th>
                <th scope="col">Фамилия</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Анна</td><td>Иванова</td></tr>
            <tr><td>2</td><td>Илья</td><td>Петров</td></tr>
            <tr><td>3</td><td>Мария</td><td>Соколова</td></tr>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/footer.php'; ?>
