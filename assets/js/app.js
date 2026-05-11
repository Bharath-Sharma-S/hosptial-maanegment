document.addEventListener('DOMContentLoaded', () => {
    if (window.AOS) AOS.init({ duration: 650, once: true, offset: 40 });
    const loader = document.getElementById('pageLoader');
    const showLoader = () => {
        document.body.classList.add('loading');
        loader?.classList.add('show');
    };
    const hideLoader = () => {
        document.body.classList.remove('loading');
        loader?.classList.remove('show');
    };

    document.querySelectorAll('.data-table').forEach((table) => {
        if (window.jQuery && jQuery.fn.DataTable) {
            jQuery(table).DataTable({ pageLength: 10, responsive: true, order: [] });
        }
    });

    const sidebar = document.getElementById('sidebar');
    document.getElementById('sidebarToggle')?.addEventListener('click', () => sidebar?.classList.toggle('open'));

    const root = document.documentElement;
    const storedTheme = localStorage.getItem('hms-theme');
    if (storedTheme) root.dataset.theme = storedTheme;
    document.getElementById('themeToggle')?.addEventListener('click', () => {
        root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
        localStorage.setItem('hms-theme', root.dataset.theme);
    });

    document.querySelectorAll('.live-search').forEach((input) => {
        const selector = input.dataset.searchTarget || '.searchable-row';
        input.addEventListener('input', () => {
            const term = input.value.toLowerCase();
            document.querySelectorAll(selector).forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('.edit-row').forEach((button) => {
        button.addEventListener('click', () => {
            const row = JSON.parse(button.dataset.row || '{}');
            const modalElement = document.getElementById('editModal');
            if (!modalElement) return;
            modalElement.querySelectorAll('[data-fill]').forEach((field) => {
                field.value = row[field.dataset.fill] ?? '';
            });
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            if (form.checkValidity()) showLoader();
        });
    });

    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href') || '';
            const target = link.getAttribute('target');
            const isDownload = link.hasAttribute('download');
            const opensModal = link.dataset.bsToggle === 'modal';
            const isHashOnly = href.startsWith('#');
            const isJavascript = href.startsWith('javascript:');
            const isExternal = href.startsWith('http') && !href.includes(window.location.host);

            if (event.defaultPrevented || target === '_blank' || isDownload || opensModal || isHashOnly || isJavascript || isExternal) {
                return;
            }

            showLoader();
        });
    });

    window.addEventListener('pageshow', hideLoader);
});

function renderLineChart(id, labels, datasets) {
    const el = document.getElementById(id);
    if (!el || !window.Chart) return;
    new Chart(el, {
        type: 'line',
        data: { labels, datasets },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text') } } },
            scales: {
                x: { ticks: { color: '#8db5c8' }, grid: { color: 'rgba(141,181,200,.12)' } },
                y: { ticks: { color: '#8db5c8' }, grid: { color: 'rgba(141,181,200,.12)' } }
            }
        }
    });
}

function renderDoughnutChart(id, labels, data) {
    const el = document.getElementById(id);
    if (!el || !window.Chart) return;
    new Chart(el, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{ data, backgroundColor: ['#20e6ff', '#34f5a2', '#3478ff', '#ff4fd8', '#ffbf47'] }]
        },
        options: { responsive: true, plugins: { legend: { labels: { color: '#8db5c8' } } } }
    });
}
