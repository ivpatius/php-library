<?php
require __DIR__ . '/queries.php';
$readers = getReaders($db);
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
            <?php foreach ($readers as $reader): ?>
                <tr>
                    <td><?= (int) $reader['id'] ?></td>
                    <td><?= htmlspecialchars($reader['first_name']) ?></td>
                    <td><?= htmlspecialchars($reader['last_name']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/footer.php'; ?>
