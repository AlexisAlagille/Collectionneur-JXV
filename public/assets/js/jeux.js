const searchInput = document.querySelector('#game-title-search');
const platformFilter = document.querySelector('#game-platform-filter');
const genreFilter = document.querySelector('#game-genre-filter');
const stateFilter = document.querySelector('#game-state-filter');
const sortSelect = document.querySelector('#game-sort');
const gameGrid = document.querySelector('#game-grid');
const countOutput = document.querySelector('#game-count');
const countLabel = document.querySelector('#game-count-label');
const emptyMessage = document.querySelector('#game-search-empty');
const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

if (gameGrid) {
    const gameCards = Array.from(gameGrid.querySelectorAll('.game-card'));

    const updateGames = () => {
        const query = normalize(searchInput.value.trim());
        const platform = platformFilter.value;
        const genre = genreFilter.value;
        const state = stateFilter.value;
        let visibleCount = 0;

        gameCards.forEach((card) => {
            const matches = normalize(card.dataset.name).includes(query)
                && (!platform || card.dataset.platforms.split(',').includes(platform))
                && (!genre || card.dataset.genre === genre)
                && (!state || card.dataset.states.split(',').includes(state));

            card.hidden = !matches;
            if (matches) {
                visibleCount += 1;
            }
        });

        const sorters = {
            recent: (left, right) => right.dataset.added.localeCompare(left.dataset.added),
            oldest: (left, right) => left.dataset.added.localeCompare(right.dataset.added),
            name: (left, right) => normalize(left.dataset.name).localeCompare(normalize(right.dataset.name)),
            release: (left, right) => right.dataset.release.localeCompare(left.dataset.release),
        };
        gameCards.sort(sorters[sortSelect.value]);
        gameCards.forEach((card) => gameGrid.appendChild(card));

        countOutput.textContent = visibleCount;
        countLabel.textContent = `JEU${visibleCount === 1 ? '' : 'X'}`;
        emptyMessage.hidden = visibleCount !== 0;
    };

    [searchInput, platformFilter, genreFilter, stateFilter, sortSelect].forEach((control) => {
        control.addEventListener(control === searchInput ? 'input' : 'change', updateGames);
    });

    updateGames();
}
