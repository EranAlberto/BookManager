document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) toggle.addEventListener('click', () => document.body.classList.toggle('sb-sidenav-toggled'));
    const search = document.querySelector('[data-search]');
    if (search) search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase('es');
        let visible = 0;
        document.querySelectorAll('[data-record]').forEach(row => {
            const match = row.textContent.toLocaleLowerCase('es').includes(query);
            row.hidden = !match;
            if (match) visible++;
        });
        const noMatch = document.getElementById('noMatch');
        if (noMatch) noMatch.hidden = visible !== 0;
    });
});
