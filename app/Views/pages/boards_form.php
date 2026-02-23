<?php
$isEdit = is_array($board) && isset($board['id']);
?>

<h1><?= $isEdit ? 'Board bearbeiten' : 'Board anlegen' ?></h1>

<form method="post"
      action="<?= $isEdit
              ? site_url('boards/edit/' . $board['id'])
              : site_url('boards/create') ?>">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Bezeichnung</label>
        <input
                class="form-control <?= isset($error['name']) ? 'is-invalid' : '' ?>"
                name="name"
                value="<?= esc($board['board'] ?? '') ?>"
        >
        <?php if (isset($error['name'])): ?>
            <div class="invalid-feedback">
                <?= $error['name'] ?>
            </div>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $isEdit ? 'Speichern' : 'Anlegen' ?>
    </button>

    <a href="<?= site_url('boards') ?>" class="btn btn-secondary">
        Abbrechen
    </a>
</form>