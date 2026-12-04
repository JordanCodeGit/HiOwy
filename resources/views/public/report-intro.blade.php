<dialog id="report-intro" aria-labelledby="report-intro-title" class="fixed inset-0 m-0 h-full max-h-none w-full max-w-none border-0 bg-white p-0 text-on-surface">
    <div class="flex h-full flex-col items-center justify-center gap-4 px-6">
        <img src="{{ asset('maskot_owy/red/maskot_1-512.webp') }}" width="160" height="184" alt="" class="h-[min(28svh,184px)] w-40 object-contain">
        <p id="report-intro-title" role="status" class="text-base font-bold">Harap tunggu</p>
        <div class="h-1.5 w-40 overflow-hidden rounded-full bg-blue-100" aria-hidden="true">
            <span class="report-intro-bar block h-full w-1/2 rounded-full bg-secondary"></span>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const intro = document.getElementById('report-intro');
        const key = 'hiowy_report_intro:' + location.pathname;
        if (!intro.showModal) return;
        try {
            if (sessionStorage.getItem(key) || sessionStorage.getItem('hiowy_reporter_state_v1:' + location.pathname)) return;
            sessionStorage.setItem(key, '1');
        } catch {
            if (performance.getEntriesByType('navigation')[0]?.type !== 'navigate') return;
        }

        intro.showModal();
        const started = performance.now();
        const fallback = setTimeout(() => intro.close(), 4500);
        document.addEventListener('alpine:initialized', async () => {
            const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const delay = ms => new Promise(resolve => setTimeout(resolve, Math.max(0, ms)));
            await Promise.all([
                Promise.race([intro.querySelector('img').decode().catch(() => {}), delay(1500)]),
                delay(reducedMotion ? 0 : 800 - (performance.now() - started)),
            ]);
            if (intro.open && !reducedMotion) {
                await intro.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 180, easing: 'ease-out', fill: 'forwards' }).finished;
            }
            clearTimeout(fallback);
            if (intro.open) intro.close();
        }, { once: true });
    })();
</script>
