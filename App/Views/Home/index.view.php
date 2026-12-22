<?php

/** @var string|null $userName */
/** @var bool $isLoggedIn */
/** @var array<string, int> $stats */
/** @var array<string, string> $statusLabels */
/** @var array<string, float> $percentage */
/** @var \App\Models\CollectionGame[] $playingGames */
/** @var \App\Models\CollectionGame[] $recentGames */
/** @var \App\Models\CollectionGame[] $plannedGames */
/** @var \Framework\Support\LinkGenerator $link */


$gameCollectionUrl = static fn(\App\Models\CollectionGame $collectionGame): string => $link->url('collection.gameForm', [
        'game_id' => $collectionGame->getGameId(),
]);
?>

<main class="body-content">
    <h1><?= $isLoggedIn ? 'Ahoj, ' . e($userName) . '.' : 'Vitaj v PlayStation Games Tracker.' ?></h1>
    <p>Tvoja ďalšia kapitola čaká. Čo si dnes zahráš?</p>

    <section class="stats-grid" aria-label="Štatistiky zbierky">
        <div class="stat-card">
            <div><strong><?= e($stats['total']) ?></strong><span>Hier v zbierke</span></div>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="m16 6 4 14"/>
                <path d="M12 6v14"/>
                <path d="M8 8v12"/>
                <path d="M4 4v16"/>
            </svg>
        </div>
        <div class="stat-card">
            <div><strong><?= e($stats['completed']) ?></strong><span>Dohraných hier</span></div>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="m16 9-5.5 5.5L8 12"/>
            </svg>
        </div>
        <div class="stat-card">
            <div><strong><?= e($stats['playing']) ?></strong><span>Rozohraných hier</span></div>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 11h4m-2-2v4m7-1h.01M18 10h.01"/>
                <path d="M6.7 5h10.6a4 4 0 0 1 4 3.6l.7 7.4a3 3 0 0 1-5 2l-1.6-1.4a2 2 0 0 0-1.4-.6H10a2 2 0 0 0-1.4.6L7 18a3 3 0 0 1-5-2l.7-7.4A4 4 0 0 1 6.7 5z"/>
            </svg>
        </div>
        <div class="stat-card">
            <div><strong><?= e($stats['plan_to_play']) ?></strong><span>V pláne zahrať</span></div>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v18m9-9H3"/>
            </svg>
        </div>
    </section>

    <section class="hero-banner">
        <div class="hero-copy">
            <h2>Aká bude ďalšia hra v tvojej zbierke?</h2>
            <p>Objavuj novinky, klasiky aj skryté klenoty.</p>
            <a class="button" href="<?= $link->url('game.index') ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/>
                </svg>
                Preskúmať katalóg
            </a>
        </div>
    </section>

    <div class="dashboard-grid">
        <section class="played-section">
            <div class="section-heading">
                <h2>Rozohrané hry</h2>
                <a href="<?= $link->url('collection.index') ?>">Moja zbierka <span>→</span></a>
            </div>
            <?php if ($playingGames === []) { ?>
                <p class="dashboard-empty">Momentálne nemáš žiadne rozohrané hry.</p>
            <?php } else { ?>
                <div class="game-grid">
                    <?php foreach ($playingGames as $collectionGame) {
                        $game = $collectionGame->getGame();
                        ?>
                        <a class="game-card" href="<?= e($gameCollectionUrl($collectionGame)) ?>">
                            <img src="<?= e($game->getCoverImage()) ?>" alt="Obal hry <?= e($game->getName()) ?>"
                                 loading="lazy">
                            <strong><?= e($game->getName()) ?></strong>
                            <small>PS<?= e($collectionGame->getPlatform()) ?> · <?= e(
                                        $collectionGame->getOwnership() === 'physical' ? 'Fyzicky' : 'Digitálne'
                                ) ?></small>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>

            <section class="recent-card">
                <div class="section-heading">
                    <h2>Nedávno pridané</h2>
                    <a href="<?= $link->url('collection.index') ?>">Celá zbierka →</a>
                </div>
                <?php if ($recentGames === []) { ?>
                    <p class="dashboard-empty">Zatiaľ nemáš v zbierke žiadne hry.</p>
                <?php } else { ?>
                    <div class="recent-list">
                        <?php foreach ($recentGames as $collectionGame) {
                            $game = $collectionGame->getGame();
                            ?>
                            <a class="recent-item" href="<?= e($gameCollectionUrl($collectionGame)) ?>">
                                <img src="<?= e($game->getCoverImage()) ?>" alt="" loading="lazy">
                                <span>
                                    <b><?= e($game->getName()) ?></b>
                                    <small>PS<?= e($collectionGame->getPlatform()) ?> · <?= e(
                                                $collectionGame->getOwnership() === 'physical' ? 'Fyzicky' : 'Digitálne'
                                        ) ?></small>
                                </span>
                                <em class="<?= $collectionGame->getStatus() === 'completed' ? 'done' : '' ?>">
                                    <?= e($statusLabels[$collectionGame->getStatus()] ?? 'Neznámy stav') ?>
                                </em>
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </section>
        </section>

        <aside class="side-column">
            <section class="panel progress-panel">
                <h2>Stav tvojej zbierky</h2>
                <div class="progress-bar" role="img" aria-label="Rozdelenie hier podľa stavu">
                    <?php foreach ($statusLabels as $status => $label) { ?>
                        <i class="<?= e($status) ?>"
                           style="width: <?= e(number_format($percentage[$status], 2, '.', '')) ?>%"></i>
                    <?php } ?>
                </div>
                <?php foreach ($statusLabels as $status => $label) { ?>
                    <div class="legend-row">
                        <span><i class="dot <?= e($status) ?>"></i><?= e($label) ?></span>
                        <b><?= e($stats[$status]) ?>
                            <small>· <?= e(number_format($percentage[$status], 0)) ?> %</small>
                        </b>
                    </div>
                <?php } ?>
            </section>

            <section class="panel wishlist-panel">
                <div class="section-heading">
                    <h2>Chcem si zahrať</h2>
                    <a href="<?= $link->url('collection.index') ?>">Moja zbierka →</a>
                </div>
                <?php if ($plannedGames === []) { ?>
                    <p class="dashboard-empty">Zatiaľ tu nemáš naplánované žiadne hry.</p>
                <?php } else { ?>
                    <div class="wishlist-list">
                        <?php foreach ($plannedGames as $collectionGame) {
                            $game = $collectionGame->getGame();
                            ?>
                            <a class="wishlist-item" href="<?= e($gameCollectionUrl($collectionGame)) ?>">
                                <img src="<?= e($game->getCoverImage()) ?>" alt="" loading="lazy">
                                <span>
                                    <b><?= e($game->getName()) ?></b>
                                    <small>PS<?= e($collectionGame->getPlatform()) ?></small>
                                </span>
                                <span class="heart" aria-hidden="true">→</span>
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </section>
        </aside>
    </div>
</main>
