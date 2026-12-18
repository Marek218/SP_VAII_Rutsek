<?php

/** @var \App\Models\Game $game */
/** @var array<string, mixed>|null $collectionGame */
/** @var \Framework\Support\LinkGenerator $link */

$isEdit = $collectionGame !== null;
$platform = (int)($collectionGame['platform'] ?? 5);
$ownership = $collectionGame['ownership'] ?? 'digital';
$status = $collectionGame['status'] ?? 'plan_to_play';
$rating = (int)($collectionGame['rating'] ?? 0);
$notes = $collectionGame['notes'] ?? '';
$statuses = [
    'plan_to_play' => 'Chcem si zahrať',
    'playing' => 'Rozohraná',
    'completed' => 'Dohraná',
    'on_hold' => 'Pozastavená',
    'dropped' => 'Nedokončená',
];
?>

<main class="body-content catalog-page">
    <section class="catalog-header">
        <div>
            <h1><?= $isEdit ? 'Upraviť hru v zbierke' : 'Pridať hru do zbierky' ?></h1>
            <p><?= e($game->getName()) ?></p>
        </div>
    </section>

    <form class="collection-form"
          method="post"
          action="<?= $link->url('game.saveCollectionGame') ?>">
        <input type="hidden" name="game_id" value="<?= e($game->getId()) ?>">

        <label for="platform">Platforma</label>
        <select id="platform" name="platform" required>
            <option value="4" <?= $platform === 4 ? 'selected' : '' ?>>PlayStation 4</option>
            <option value="5" <?= $platform === 5 ? 'selected' : '' ?>>PlayStation 5</option>
        </select>

        <label for="ownership">Vlastníctvo</label>
        <select id="ownership" name="ownership" required>
            <option value="physical" <?= $ownership === 'physical' ? 'selected' : '' ?>>Fyzická kópia</option>
            <option value="digital" <?= $ownership === 'digital' ? 'selected' : '' ?>>Digitálna kópia</option>
        </select>

        <label for="status">Stav hry</label>
        <select id="status" name="status" required>
            <?php foreach ($statuses as $value => $label) { ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php } ?>
        </select>

        <label for="rating">Hodnotenie (0–10)</label>
        <input id="rating" name="rating" type="number" min="0" max="10"
               value="<?= e($rating) ?>" required>

        <label for="notes">Poznámka (max. 32 znakov)</label>
        <input id="notes" name="notes" type="text" maxlength="32"
               value="<?= e($notes) ?>">

        <div class="collection-form-actions">
            <button class="button" type="submit">
                <?= $isEdit ? 'Uložiť zmeny' : 'Pridať do zbierky' ?>
            </button>
            <a class="catalog-card-link"
               href="<?= $link->url($isEdit ? 'home.collection' : 'home.catalog') ?>">Zrušiť</a>
        </div>
    </form>
</main>
