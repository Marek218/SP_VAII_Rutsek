
<?php

/** @var \App\Models\Game[] $games */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>

<main class="body-content catalog-page">
    <section class="catalog-header">
        <div>
            <h1>Katalóg hier</h1>
            <p>Objav príbehy, ku ktorým sa budeš chcieť vracať.</p>
        </div>
    </section>

    <section class="catalog-filters" aria-label="Filtrovanie hier">
        <label>
            Hľadať podľa názvu
            <input id="catalog-search" type="search" placeholder="Názov hry...">
        </label>

        <label>
            Vývojár
            <select id="catalog-developer">
                <option value="">Všetci vývojári</option>
            </select>
        </label>

        <label>
            Rok vydania
            <input id="catalog-year" type="number"
                   min="1970" max="2100" placeholder="Napr. 2023">
        </label>

        <button id="catalog-reset" type="button">Vymazať filtre</button>

        <p id="catalog-results" aria-live="polite"></p>
        <p id="catalog-no-results" hidden>Nenašli sa žiadne hry.</p>
    </section>

    <?php if ($games === []) { ?>
        <section class="catalog-empty">
            <h2>Katalóg je zatiaľ prázdny</h2>
            <p>Hry bude možné zobraziť po ich pridaní v administrácii.</p>
        </section>
    <?php } else { ?>
        <section class="catalog-grid" aria-label="Katalóg hier">
            <?php foreach ($games as $game) {
                $coverImage = $game->getCoverImage();
                $developer = $game->getOneRelated(
                        \App\Models\Developer::class,
                        'developer_id'
                );
                ?>
                <article class="catalog-card"
                         data-name="<?= e($game->getName() ?? '') ?>"
                         data-year="<?= e((string)($game->getReleaseDate() ?? '')) ?>"
                         data-developer="<?= e($developer?->getName() ?? '') ?>">
                    <div class="catalog-cover">
                        <img src="<?= e($coverImage) ?>"
                             alt="Obal hry <?= e($game->getName()) ?>">
                    </div>

                    <div class="catalog-card-content">
                        <div class="catalog-card-meta">
                            <span><?= e($game->getReleaseDate()) ?></span>
                            <?php if ($developer) { ?>
                                <span><?= e($developer->getName()) ?></span>
                            <?php } ?>
                        </div>

                        <h2><?= e($game->getName()) ?></h2>
                        <p><?= e($game->getDescription()) ?></p>

                        <?php if ($user->isLoggedIn()) { ?>
                            <form method="post" action="<?= $link->url('game.addToCollection') ?>">
                                <input type="hidden" name="game_id" value="<?= e($game->getId()) ?>">
                                <input type="hidden" name="platform" value="5">
                                <input type="hidden" name="ownership" value="digital">
                                <input type="hidden" name="status" value="plan_to_play">
                                <input type="hidden" name="rating" value="0">
                                <input type="hidden" name="notes" value="">

                                <button class="add-developer-button" type="submit">Pridať do zbierky</button>
                            </form>
                        <?php } else { ?>
                            <a class="catalog-card-link" href="<?= $link->url('auth.login') ?>">
                                Prihlás sa a pridaj do zbierky
                            </a>
                        <?php } ?>
                    </div>
                </article>
            <?php } ?>
        </section>
    <?php } ?>
</main>
