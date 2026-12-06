@props(['stats', 'isAdmin' => false])

<section aria-label="Statistiques graphiques" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <h3 class="font-headline text-base font-bold text-on-surface">CO₂ moyen par catégorie (kg)</h3>
        <div class="mt-4 h-60"><canvas id="chart-co2-categorie"></canvas></div>
    </div>

    <div class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <h3 class="font-headline text-base font-bold text-on-surface">Répartition Éco-Score (A à E)</h3>
        <div class="mt-4 h-60"><canvas id="chart-eco-grades"></canvas></div>
    </div>

    <div class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <h3 class="font-headline text-base font-bold text-on-surface">Produits par label</h3>
        <div class="mt-4 h-60"><canvas id="chart-labels"></canvas></div>
    </div>

    <div class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <h3 class="font-headline text-base font-bold text-on-surface">
            {{ $isAdmin ? 'Analyses anti-greenwashing par niveau' : 'Produits enregistrés par mois' }}
        </h3>
        <div class="mt-4 h-60"><canvas id="chart-quatrieme"></canvas></div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (() => {
        if (typeof Chart === 'undefined') return;
        const stats = @json($stats);
        const isAdmin = @json($isAdmin);

        const mkChart = (id, type, labels, data, colors) => {
            const el = document.getElementById(id);
            if (!el) return;
            new Chart(el, {
                type,
                data: {
                    labels,
                    datasets: [{ data, backgroundColor: colors, borderRadius: 6 }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: type === 'doughnut' } },
                },
            });
        };

        mkChart(
            'chart-co2-categorie',
            'bar',
            Object.keys(stats.co2ParCategorie ?? {}),
            Object.values(stats.co2ParCategorie ?? {}),
            '#2D6A4F'
        );

        mkChart(
            'chart-eco-grades',
            'doughnut',
            Object.keys(stats.repartitionGrades ?? {}),
            Object.values(stats.repartitionGrades ?? {}),
            ['#1B4332', '#2D6A4F', '#52B788', '#9A5B13', '#BA1A1A']
        );

        mkChart(
            'chart-labels',
            'bar',
            Object.keys(stats.parLabel ?? {}),
            Object.values(stats.parLabel ?? {}),
            '#52B788'
        );

        if (isAdmin) {
            mkChart(
                'chart-quatrieme',
                'doughnut',
                Object.keys(stats.greenwashingParNiveau ?? {}),
                Object.values(stats.greenwashingParNiveau ?? {}),
                ['#52B788', '#9A5B13', '#BA1A1A']
            );
        } else {
            mkChart(
                'chart-quatrieme',
                'line',
                Object.keys(stats.parMois ?? {}),
                Object.values(stats.parMois ?? {}),
                '#1B4332'
            );
        }
    })();
</script>
