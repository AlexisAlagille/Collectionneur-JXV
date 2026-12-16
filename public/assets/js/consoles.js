const searchInput = document.querySelector('#console-search');
const manufacturerFilter = document.querySelector('#console-manufacturer-filter');
const typeFilter = document.querySelector('#console-type-filter');
const sortSelect = document.querySelector('#console-sort');
const consoleGrid = document.querySelector('#console-grid');
const countOutput = document.querySelector('#console-count');
const countLabel = document.querySelector('#console-count-label');
const emptyMessage = document.querySelector('#console-filter-empty');

if (consoleGrid) {
    const consoleCards = Array.from(consoleGrid.querySelectorAll('.console-card'));
    const normalize = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

    const updateConsoles = () => {
        const query = normalize(searchInput.value.trim());
        const manufacturer = manufacturerFilter.value;
        const type = normalize(typeFilter.value);
        let visibleCount = 0;

        consoleCards.forEach((card) => {
            const matches = normalize(card.dataset.name).includes(query)
                && (!manufacturer || card.dataset.manufacturer === manufacturer)
                && (!type || normalize(card.dataset.type) === type);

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
        consoleCards.sort(sorters[sortSelect.value]);
        consoleCards.forEach((card) => consoleGrid.appendChild(card));

        countOutput.textContent = visibleCount;
        countLabel.textContent = `CONSOLE${visibleCount === 1 ? '' : 'S'}`;
        emptyMessage.hidden = visibleCount !== 0;
    };

    [searchInput, manufacturerFilter, typeFilter, sortSelect].forEach((control) => {
        control.addEventListener(control === searchInput ? 'input' : 'change', updateConsoles);
    });

    updateConsoles();
}

/*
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
*/
