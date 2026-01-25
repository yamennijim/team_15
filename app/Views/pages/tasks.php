<a href="<?= site_url('tasks/create') ?>" class="btn btn-success mb-3">
    + Neu
</a>

<h1>Tasks</h1>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Task</th>
        <th>Erinnerungsdatum</th>
        <th>Aktionen</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($tasks as $t): ?>
        <tr>
            <td><?= esc($t['id']) ?></td>
            <td><?= esc($t['tasks']) ?></td>
            <td><?= esc($t['erinnerungsdatum']) ?></td>
            <td>
                <a class="btn btn-warning btn-sm"
                   href="<?= site_url('tasks/edit/' . $t['id']) ?>">
                    Edit
                </a>

                <form action="<?= site_url('tasks/delete/' . $t['id']) ?>"
                      method="post"
                      style="display:inline;"
                      onsubmit="return confirm('Task wirklich löschen?');">
                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>