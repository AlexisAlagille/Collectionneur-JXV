const searchInput = document.querySelector('#console-name-search');
const consoleCards = document.querySelectorAll('.console-card');
const emptyMessage = document.querySelector('#console-search-empty');
const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

searchInput.addEventListener('input', () => {
    const query = normalize(searchInput.value.trim());
    let hasResults = false;

    consoleCards.forEach((card) => {
        const name = normalize(card.querySelector('.console-card__name').textContent);
        const matches = name.includes(query);

        card.hidden = !matches;
        if (matches) {
            hasResults = true;
        }
    });

    if (emptyMessage) {
        emptyMessage.hidden = hasResults;
    }
});
