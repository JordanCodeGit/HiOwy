<script>
    (() => {
        const key = 'hiowy.theme';
        const root = document.documentElement;
        function apply(theme) {
            const dark = theme === 'dark';
            root.dataset.theme = dark ? 'dark' : 'light';
            for (const button of document.querySelectorAll('[data-theme-toggle]')) {
                button.setAttribute('aria-pressed', String(dark));
                button.title = dark ? 'Gunakan mode terang' : 'Gunakan mode gelap';
            }
        }
        function restore() {
            try { apply(localStorage.getItem(key)); }
            catch { apply(root.dataset.theme); }
        }
        restore();
        document.addEventListener('DOMContentLoaded', () => apply(root.dataset.theme));
        document.addEventListener('click', event => {
            if (!event.target.closest('[data-theme-toggle]')) return;
            const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            apply(theme);
            try { localStorage.setItem(key, theme); } catch {}
        });
        window.addEventListener('storage', event => {
            if (event.key === key || event.key === null) restore();
        });
        window.addEventListener('pageshow', restore);
    })();
</script>
