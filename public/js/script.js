const initializeCatalogFilters = () => {
    const grid = document.querySelector('.catalog-grid');
    const search = document.querySelector('#catalog-search');
    const developer = document.querySelector('#catalog-developer');
    const year = document.querySelector('#catalog-year');
    const reset = document.querySelector('#catalog-reset');
    const results = document.querySelector('#catalog-results');
    const noResults = document.querySelector('#catalog-no-results');

    if (!grid || !search || !developer || !year || !reset) {
        return;
    }

    const cards = grid.querySelectorAll('.catalog-card');

    // Pridanie developerov do výberu
    cards.forEach(card => {
        const name = card.dataset.developer;
        if (name && ![...developer.options].some(option => option.value === name)) {
            developer.add(new Option(name, name));
        }
    });

    // Funkcia na filtrovanie hier
    const filterGames = () => {
        const searchText = search.value.toLowerCase();
        const selectedDeveloper = developer.value;
        const selectedYear = year.value;

        let count = 0;

        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const gameDeveloper = card.dataset.developer;
            const gameYear = card.dataset.year;

            const matchesName = name.includes(searchText);
            const matchesDeveloper = !selectedDeveloper
                || gameDeveloper === selectedDeveloper;
            const matchesYear = !selectedYear
                || gameYear === selectedYear;

            if (matchesName && matchesDeveloper && matchesYear) {
                card.hidden = false;
                count++;
            } else {
                card.hidden = true;
            }
        });

        // Aktualizácia počtu výsledkov
        if (results) {
            results.textContent = `Zobrazených ${count} z ${cards.length} hier`;
        }

        // Zobrazenie informácie, ak sa nič nenašlo
        if (noResults) {
            noResults.hidden = count > 0;
        }
    };

    // Spustenie filtrovania pri zmene hodnôt
    search.addEventListener('input', filterGames);
    developer.addEventListener('change', filterGames);
    year.addEventListener('input', filterGames);

    // Vymazanie všetkých filtrov
    reset.addEventListener('click', () => {
        search.value = '';
        developer.value = '';
        year.value = '';

        filterGames();
    });

    // Filtrovanie pri načítaní stránky
    filterGames();
};

document.addEventListener('DOMContentLoaded', initializeCatalogFilters);