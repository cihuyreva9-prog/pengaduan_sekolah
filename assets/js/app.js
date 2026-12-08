document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!window.confirm(element.dataset.confirm || 'Apakah Anda yakin?')) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-filter-table]').forEach((input) => {
        input.addEventListener('input', () => {
            const table = document.querySelector(input.dataset.filterTable);
            if (!table) return;
            const query = input.value.toLocaleLowerCase('id');
            table.querySelectorAll('tbody tr').forEach((row) => {
                row.hidden = !row.innerText.toLocaleLowerCase('id').includes(query);
            });
        });
    });
});
