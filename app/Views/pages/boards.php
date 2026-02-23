<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Boards</h2>

        <a href="<?= site_url('boards/create') ?>"
           class="btn btn-primary btn-sm">
            + Neu
        </a>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Bezeichnung</th>
            <th>Aktionen</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach (($boards ?? []) as $b): ?>
            <tr>
                <td><?= esc($b['id']) ?></td>
                <td><?= esc($b['board']) ?></td>
                <td>
                    <div class="d-flex gap-2">

                        <a href="<?= site_url('boards/edit/' . $b['id']) ?>"
                           class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                           style="width:34px;height:34px;">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form action="<?= site_url('boards/delete/' . $b['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Board wirklich löschen?');"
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

        <?php if (empty($boards)): ?>
            <tr>
                <td colspan="3" class="text-muted text-center">
                    Keine Boards vorhanden
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>