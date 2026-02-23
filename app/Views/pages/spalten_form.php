<?php
$isEdit = is_array($spalte) && isset($spalte['id']);
?>

<h1><?= $isEdit ? 'Spalte bearbeiten' : 'Spalte anlegen' ?></h1>

<form method="post"
      action="<?= $isEdit
              ? site_url('spalten/edit/' . $spalte['id'])
              : site_url('spalten/create') ?>">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Board</label>
        <select
                class="form-select <?= isset($error['boardsid']) ? 'is-invalid' : '' ?>"
                name="boardsid"
        >
            <option value="">-- Bitte wählen --</option>

            <?php foreach (($boards ?? []) as $b): ?>
                <?php
                $selected =
                        (string)($spalte['boardsid'] ?? '') === (string)$b['id']
                                ? 'selected' : '';
                ?>
                <option value="<?= esc($b['id']) ?>" <?= $selected ?>>
                    <?= esc($b['board']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if (isset($error['boardsid'])): ?>
            <div class="invalid-feedback">
                <?= $error['boardsid'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Spalte</label>
        <input
                class="form-control <?= isset($error['spalte']) ? 'is-invalid' : '' ?>"
                name="spalte"
                value="<?= esc($spalte['spalte'] ?? '') ?>"
        >
        <?php if (isset($error['spalte'])): ?>
            <div class="invalid-feedback">
                <?= $error['spalte'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Spaltenbeschreibung</label>
        <textarea
                class="form-control <?= isset($error['beschreibung']) ? 'is-invalid' : '' ?>"
                name="beschreibung"
                rows="4"
        ><?= esc($spalte['beschreibung'] ?? ($spalte['spaltenbeschreibung'] ?? '')) ?></textarea>

        <?php if (isset($error['beschreibung'])): ?>
            <div class="invalid-feedback">
                <?= $error['beschreibung'] ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Sortid</label>
        <input
                class="form-control <?= isset($error['sortid']) ? 'is-invalid' : '' ?>"
                name="sortid"
                value="<?= esc($spalte['sortid'] ?? '') ?>"
        >
        <?php if (isset($error['sortid'])): ?>
            <div class="invalid-feedback">
                <?= $error['sortid'] ?>
            </div>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $isEdit ? 'Speichern' : 'Anlegen' ?>
    </button>

    <a href="<?= site_url('spalten') ?>" class="btn btn-secondary">
        Abbrechen
    </a>
</form>