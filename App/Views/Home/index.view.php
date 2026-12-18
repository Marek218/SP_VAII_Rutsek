<?php

/** @var string|null $userName */
/** @var bool $isLoggedIn */
/** @var array<string, int> $stats */
/** @var array<string, string> $statusLabels */
/** @var array<int, array{label: string, class: string, count: int, percentage: float}> $statusStats */
/** @var array<int, array<string, mixed>> $playingGames */
/** @var array<int, array<string, mixed>> $recentGames */
/** @var array<int, array<string, mixed>> $plannedGames */
/** @var \Framework\Support\LinkGenerator $link */

$gameCollectionUrl = static fn(array $game): string => $link->url('game.collectionForm', [
        'game_id' => $game['game_id'],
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
            <div><strong><?= e($stats['planned']) ?></strong><span>V pláne zahrať</span></div>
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
            <a class="button" href="<?= $link->url('home.catalog') ?>">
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
                <a href="<?= $link->url('home.collection') ?>">Moja zbierka <span>→</span></a>
            </div>
            <?php if ($playingGames === []) { ?>
                <p class="dashboard-empty">Momentálne nemáš žiadne rozohrané hry.</p>
            <?php } else { ?>
                <div class="game-grid">
                    <?php foreach ($playingGames as $game) { ?>
                        <a class="game-card" href="<?= e($gameCollectionUrl($game)) ?>">
                            <img src="<?= e($game['cover_image']) ?>" alt="Obal hry <?= e($game['name']) ?>"
                                 loading="lazy">
                            <strong><?= e($game['name']) ?></strong>
                            <small>PS<?= e($game['platform']) ?> · <?= e(
                                        $game['ownership'] === 'physical' ? 'Fyzicky' : 'Digitálne'
                                ) ?></small>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>

            <section class="recent-card">
                <div class="section-heading">
                    <h2>Nedávno pridané</h2>
                    <a href="<?= $link->url('home.collection') ?>">Celá zbierka →</a>
                </div>
                <?php if ($recentGames === []) { ?>
                    <p class="dashboard-empty">Zatiaľ nemáš v zbierke žiadne hry.</p>
                <?php } else { ?>
                    <div class="recent-list">
                        <?php foreach ($recentGames as $game) { ?>
                            <a class="recent-item" href="<?= e($gameCollectionUrl($game)) ?>">
                                <img src="<?= e($game['cover_image']) ?>" alt="" loading="lazy">
                                <span>
                                    <b><?= e($game['name']) ?></b>
                                    <small>PS<?= e($game['platform']) ?> · <?= e(
                                                $game['ownership'] === 'physical' ? 'Fyzicky' : 'Digitálne'
                                        ) ?></small>
                                </span>
                                <em class="<?= $game['status'] === 'completed' ? 'done' : '' ?>">
                                    <?= e($statusLabels[$game['status']] ?? 'Neznámy stav') ?>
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
                <div class="progress-bar" aria-label="Rozdelenie hier podľa stavu">
                    <?php foreach ($statusStats as $status) { ?>
                        <i class="<?= e($status['class']) ?>"
                           style="width: <?= e(number_format($status['percentage'], 2, '.', '')) ?>%"
                           title="<?= e($status['label'] . ': ' . $status['count']) ?>"></i>
                    <?php } ?>
                </div>
                <?php foreach ($statusStats as $status) { ?>
                    <div class="legend-row">
                        <span><i class="dot <?= e($status['class']) ?>"></i><?= e($status['label']) ?></span>
                        <b><?= e($status['count']) ?>
                            <small>· <?= e(number_format($status['percentage'], 0)) ?> %</small>
                        </b>
                    </div>
                <?php } ?>
            </section>

            <section class="panel wishlist-panel">
                <div class="section-heading">
                    <h2>Chcem si zahrať</h2>
                    <a href="<?= $link->url('home.collection') ?>">Moja zbierka →</a>
                </div>
                <?php if ($plannedGames === []) { ?>
                    <p class="dashboard-empty">Zatiaľ tu nemáš naplánované žiadne hry.</p>
                <?php } else { ?>
                    <div class="wishlist-list">
                        <?php foreach ($plannedGames as $game) { ?>
                            <a class="wishlist-item" href="<?= e($gameCollectionUrl($game)) ?>">
                                <img src="<?= e($game['cover_image']) ?>" alt="" loading="lazy">
                                <span>
                                    <b><?= e($game['name']) ?></b>
                                    <small>PS<?= e($game['platform']) ?></small>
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
