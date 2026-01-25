<a href="<?= site_url('spalten/create') ?>" class="btn btn-success mb-3">
    + Neu
</a>

<h1>Spalten</h1>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Board</th>
        <th>Sortid</th>
        <th>Spalte</th>
        <th>Spaltenbeschreibung</th>
        <th>Aktionen</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach (($spalten ?? []) as $s): ?>
        <tr>
            <td><?= esc($s['id']) ?></td>
            <td><?= esc($s['boardname'] ?? $s['boardsid']) ?></td>
            <td><?= esc($s['sortid']) ?></td>
            <td><?= esc($s['spalte']) ?></td>
            <td><?= esc($s['spaltenbeschreibung']) ?></td>
            <td>
                <a class="btn btn-warning btn-sm"
                   href="<?= site_url('spalten/edit/' . $s['id']) ?>">
                    Edit
                </a>

                <form action="<?= site_url('spalten/delete/' . $s['id']) ?>"
                      method="post"
                      style="display:inline;"
                      onsubmit="return confirm('Spalte wirklich löschen?');">
                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>