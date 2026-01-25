<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Personen</title>
</head>
<body>

<h1>Personen</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Vorname</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    <?php foreach ($personen as $person): ?>
        <tr>
            <td><?= esc($person['id']) ?></td>
            <td><?= esc($person['vorname']) ?></td>
            <td><?= esc($person['name']) ?></td>
            <td><?= esc($person['email']) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
