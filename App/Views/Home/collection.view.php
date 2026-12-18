<?php

/** @var array<int, array<string, mixed>> $games */
/** @var bool $added */
/** @var bool $alreadyAdded */
/** @var bool $updated */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="body-content catalog-page">
    <section class="catalog-header">
        <div>
            <h1>Moja zbierka</h1>
            <p>Hry pridané do tvojej osobnej zbierky.</p>
        </div>
        <a class="button" href="<?= $link->url('home.catalog') ?>">Preskúmať katalóg</a>
    </section>

    <?php if ($added) { ?>
        <p role="status">Hra bola pridaná do tvojej zbierky.</p>
    <?php } elseif ($alreadyAdded) { ?>
        <p role="status">Táto hra už v tvojej zbierke je.</p>
    <?php } elseif ($updated) { ?>
        <p role="status">Údaje hry boli upravené.</p>
    <?php } ?>

    <?php if ($games === []) { ?>
        <section class="catalog-empty">
            <h2>Zbierka je zatiaľ prázdna</h2>
            <p>Vyber si hry z katalógu a pridaj ich do svojej zbierky.</p>
        </section>
    <?php } else { ?>
        <section class="catalog-grid" aria-label="Hry v mojej zbierke">
            <?php foreach ($games as $game) { ?>
                <article class="catalog-card">
                    <div class="catalog-cover">
                        <img src="<?= e($game['cover_image']) ?>"
                             alt="Obal hry <?= e($game['name']) ?>" loading="lazy">
                    </div>
                    <div class="catalog-card-content">
                        <div class="catalog-card-meta">
                            <span><?= e($game['release_date']) ?></span>
                            <?php if ($game['developer_name'] !== null) { ?>
                                <span><?= e($game['developer_name']) ?></span>
                            <?php } ?>
                        </div>
                        <h2><?= e($game['name']) ?></h2>
                        <p><?= e($game['description']) ?></p>
                        <p>
                            <?= e('PS' . $game['platform']) ?> ·
                            <?= e($game['ownership'] === 'physical' ? 'Fyzicky' : 'Digitálne') ?> ·
                            <?= e(match ($game['status']) {
                                'completed' => 'Dohraná',
                                'playing' => 'Rozohraná',
                                'on_hold' => 'Pozastavená',
                                'dropped' => 'Nedokončená',
                                default => 'Nehraná',
                            }) ?>
                        </p>
                        <?php if ((int)$game['rating'] > 0) { ?>
                            <p>Hodnotenie: <?= e($game['rating']) ?>/10</p>
                        <?php } ?>
                        <?php if ($game['notes'] !== null && $game['notes'] !== '') { ?>
                            <p>Poznámka: <?= e($game['notes']) ?></p>
                        <?php } ?>
                        <a class="button" href="<?= $link->url('game.collectionForm', [
                            'game_id' => $game['game_id'],
                        ]) ?>">Upraviť údaje</a>
                    </div>
                </article>
            <?php } ?>
        </section>
    <?php } ?>
</main>