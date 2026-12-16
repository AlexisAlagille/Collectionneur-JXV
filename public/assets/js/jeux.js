const searchInput = document.querySelector('#game-title-search');
const gameCards = document.querySelectorAll('.game-card');
const emptyMessage = document.querySelector('#game-search-empty');
const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

searchInput.addEventListener('input', () => {
    const query = normalize(searchInput.value.trim());
    let hasResults = false;

    gameCards.forEach((card) => {
        const title = normalize(card.querySelector('.game-card__name').textContent);
        const matches = title.includes(query);

        card.hidden = !matches;
        if (matches) {
            hasResults = true;
        }
    });

    if (emptyMessage) {
        emptyMessage.hidden = hasResults;
    }
});
