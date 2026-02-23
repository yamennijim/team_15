<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Spalten</h2>

        <a href="<?= site_url('spalten/create') ?>"
           class="btn btn-primary btn-sm">
            + Neu
        </a>
    </div>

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
                <td><?= esc($s['boardname'] ?? '-') ?></td>
                <td><?= esc($s['sortid']) ?></td>
                <td><?= esc($s['spalte']) ?></td>
                <td><?= esc($s['spaltenbeschreibung']) ?></td>
                <td>
                    <div class="d-flex gap-2">

                        <a href="<?= site_url('spalten/edit/' . $s['id']) ?>"
                           class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                           style="width:34px;height:34px;">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form action="<?= site_url('spalten/delete/' . $s['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Spalte wirklich löschen?');"
                              class="m-0 p-0">
                            <?= csrf_field() ?>

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                    style="width:34px;height:34px;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (empty($spalten)): ?>
            <tr>
                <td colspan="6" class="text-muted text-center">
                    Keine Spalten vorhanden
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>