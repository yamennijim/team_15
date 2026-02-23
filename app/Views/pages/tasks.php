<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h2 class="mb-2">Tasks</h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="dropdown">
                <?php
                $activeName = 'Boards';
                foreach (($boards ?? []) as $b) {
                    if (($activeBoardId ?? null) == $b['id']) {
                        $activeName = $b['board'];
                        break;
                    }
                }
                ?>
                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <?= esc($activeName) ?>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <?php foreach (($boards ?? []) as $b): ?>
                        <li>
                            <a class="dropdown-item" href="<?= site_url('tasks?boardid=' . $b['id']) ?>">
                                <?= esc($b['board']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <form class="d-flex gap-2" method="get" action="<?= site_url('tasks') ?>">
                <input type="hidden" name="boardid" value="<?= esc($activeBoardId ?? '') ?>">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Suchen"
                       value="<?= esc($q ?? ($_GET['q'] ?? '')) ?>" style="width: 220px;">
                <button class="btn btn-outline-secondary btn-sm" type="submit">OK</button>
            </form>
        </div>
    </div>

    <div class="d-flex flex-row gap-3 overflow-auto pb-2">

        <?php foreach ($spalten as $s): ?>
            <div class="card shadow-sm" style="min-width: 320px; max-width: 320px;">
                <div class="card-header bg-white">
                    <div class="fw-semibold"><?= esc($s['spalte']) ?></div>
                    <?php if (!empty($s['beschreibung'])): ?>
                        <div class="text-muted small"><?= esc($s['beschreibung']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="card-body drag-container" data-spaltenid="<?= $s['id'] ?>" style="min-height: 520px;">
                    <?php $hatTasks = false; ?>

                    <?php foreach ($tasks as $t): ?>
                        <?php if (($t['spaltenid'] ?? null) == $s['id']): ?>
                            <?php $hatTasks = true; ?>

                            <div class="card mb-2 border task-item" data-task-id="<?= $t['id'] ?>">
                                <div class="card-body py-2">

                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="fw-semibold">
                                            <?= esc($t['tasks']) ?>
                                        </div>

                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('tasks/edit/' . $t['id'] . '?boardid=' . ($activeBoardId ?? '')) ?>"
                                               class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                               style="width:34px;height:34px;">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form action="<?= site_url('tasks/delete/' . $t['id']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Task wirklich löschen?');"
                                                  class="m-0 p-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="boardid" value="<?= esc($activeBoardId ?? '') ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                                        style="width:34px;height:34px;">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </div>

                                    <div class="text-muted small">
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= esc($t['erinnerungsdatum'] ?? '-') ?>
                                    </div>

                                    <div class="text-muted small">
                                        <i class="fa-regular fa-user"></i>
                                        <?= esc($t['person_name'] ?? '–') ?>
                                    </div>

                                    <?php if (!empty($t['task_icon'])): ?>
                                        <div class="text-muted small">
                                            <i class="<?= esc($t['task_icon']) ?>"></i>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>

                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if (!$hatTasks): ?>
                        <div class="text-muted small">Keine Tasks</div>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-white">
                    <a class="btn btn-primary btn-sm w-100"
                       href="<?= site_url('tasks/create?boardid=' . ($activeBoardId ?? '') . '&spaltenid=' . $s['id']) ?>">
                        + Neu
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const containers = Array.from(document.querySelectorAll('.drag-container'));
        const drake = dragula(containers);

        const csrfName = "<?= csrf_token() ?>";
        let csrfHash   = "<?= csrf_hash() ?>";

        function getTaskIdsFromContainer(container) {
            return Array.from(container.querySelectorAll('.task-item'))
                .map(el => el.dataset.taskId);
        }

        drake.on('drop', function (el, target, source, sibling) {

            if (!target || !target.dataset.spaltenid) return;

            const targetSpaltenId = target.dataset.spaltenid;
            const sourceSpaltenId = source && source.dataset ? source.dataset.spaltenid : null;

            const columns = {};
            columns[targetSpaltenId] = getTaskIdsFromContainer(target);

            if (sourceSpaltenId && sourceSpaltenId !== targetSpaltenId) {
                columns[sourceSpaltenId] = getTaskIdsFromContainer(source);
            }

            const payload = { columns };

            const fd = new FormData();
            fd.append('action', 'saveOrder');
            fd.append('payload', JSON.stringify(payload));
            fd.append(csrfName, csrfHash);

            fetch("<?= site_url('tasks') ?>", { method: "POST", body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.csrfHash) csrfHash = data.csrfHash;
                    if (data.status !== 'ok') {
                        alert("Speichern fehlgeschlagen");
                    }
                })
                .catch(() => alert("Speichern fehlgeschlagen"));
        });
    });
</script>