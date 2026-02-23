<h1><?= $task ? 'Task bearbeiten' : 'Task anlegen' ?></h1>

<form method="post"
      action="<?= $task
              ? site_url('tasks/edit/' . $task['id'])
              : site_url('tasks/create') ?>">

    <?= csrf_field() ?>

    <input type="hidden" name="boardid"
           value="<?= esc($boardid ?? ($_GET['boardid'] ?? '')) ?>">

    <input type="hidden" name="spaltenid"
           value="<?= esc($task['spaltenid'] ?? ($spaltenid ?? '')) ?>">

    <div class="mb-3">
        <label class="form-label">Person</label>

        <select
                class="form-select <?= isset($error['personenid']) ? 'is-invalid' : '' ?>"
                name="personenid"
        >
            <option value="">-- Bitte wählen --</option>

            <?php foreach (($personen ?? []) as $p): ?>
                <?php
                $selected =
                        (string)($task['personenid'] ?? '') === (string)$p['id']
                                ? 'selected' : '';
                ?>
                <option value="<?= esc($p['id']) ?>" <?= $selected ?>>
                    <?= esc($p['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if (isset($error['personenid'])): ?>
            <div class="invalid-feedback">
                <?= $error['personenid'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Task</label>
        <input class="form-control" name="tasks"
               value="<?= esc($task['tasks'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Erinnerungsdatum</label>
        <input type="datetime-local" class="form-control" name="erinnerungsdatum"
               value="<?php
               if (!empty($task['erinnerungsdatum'])) {
                   echo esc(date('Y-m-d\TH:i', strtotime($task['erinnerungsdatum'])));
               }
               ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Notizen</label>
        <textarea class="form-control" name="notizen"><?= esc($task['notizen'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $task ? 'Speichern' : 'Anlegen' ?>
    </button>

    <a href="<?= site_url('tasks?boardid=' . esc($boardid ?? ($_GET['boardid'] ?? ''))) ?>" class="btn btn-secondary">
        Abbrechen
    </a>
</form>