<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta
        name="author"
        content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
    <meta name="generator" content="Astro v5.13.2" />
    <title>Market Search</title>
    <link
        rel="canonical"
        href="https://getbootstrap.com/docs/5.3/examples/blog/" />

    <link href="{{ asset('/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{asset('/css/cover.css')}}" rel="stylesheet" />

    <script src="{{asset('/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <meta name="theme-color" content="#712cf9" />
    <link
        href="https://fonts.googleapis.com/css?family=Playfair+Display:700,900&display=swap"
        rel="stylesheet" />
    <link href="blog.css" rel="stylesheet" />

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        .b-example-divider {
            width: 100%;
            height: 3rem;
            background-color: #0000001a;
            border: solid rgba(0, 0, 0, 0.15);
            border-width: 1px 0;
            box-shadow:
                inset 0 0.5em 1.5em #0000001a,
                inset 0 0.125em 0.5em #00000026;
        }

        .b-example-vr {
            flex-shrink: 0;
            width: 1.5rem;
            height: 100vh;
        }

        .bi {
            vertical-align: -0.125em;
            fill: currentColor;
        }

        .nav-scroller {
            position: relative;
            z-index: 2;
            height: 2.75rem;
            overflow-y: hidden;
        }

        .nav-scroller .nav {
            display: flex;
            flex-wrap: nowrap;
            padding-bottom: 1rem;
            margin-top: -1px;
            overflow-x: auto;
            text-align: center;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .btn-bd-primary {
            --bd-violet-bg: #712cf9;
            --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
            --bs-btn-font-weight: 600;
            --bs-btn-color: var(--bs-white);
            --bs-btn-bg: var(--bd-violet-bg);
            --bs-btn-border-color: var(--bd-violet-bg);
            --bs-btn-hover-color: var(--bs-white);
            --bs-btn-hover-bg: #6528e0;
            --bs-btn-hover-border-color: #6528e0;
            --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
            --bs-btn-active-color: var(--bs-btn-hover-color);
            --bs-btn-active-bg: #5a23c8;
            --bs-btn-active-border-color: #5a23c8;
        }

        .bd-mode-toggle {
            z-index: 1500;
        }

        .bd-mode-toggle .bi {
            width: 1em;
            height: 1em;
        }

        .bd-mode-toggle .dropdown-menu .active .bi {
            display: block !important;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-dark sticky-lg-top">
        <div class="container-fluid">
            <div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column">
                <header class="mb-auto">
                    <div>
                        <h3 class="float-md-start mb-0">Market Search NCG</h3>
                        <nav class="nav nav-masthead justify-content-center float-md-end">
                            <a
                                class="nav-link fw-bold py-1 px-0 active"
                                aria-current="page"
                                href="/">Home</a>
                            <a class="nav-link fw-bold py-1 px-0" href="#">Features</a>
                            <a class="nav-link fw-bold py-1 px-0" href="#">Contact</a>
                        </nav>
                    </div>
                </header>
            </div>
        </div>
    </nav>

    <!-- Google Maps Embed API -->
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d17446541.662699547!2d-111.23193145568638!3d40.98460323463471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sEstados%20Unidos!5e0!3m2!1ses!2smx!4v1758689219593!5m2!1ses!2smx" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    <main class="container">
        <div class="album py-5">
            <div class="container">
                <div class="row g-5">
                    <div class="col-md-8">
                        <h2 class="display-5 link-body-emphasis mb-1">Market Metrics of {{$nombre}}</h2>

                        <!--        <h3 class="pb-4 mb-4 fst-italic border-bottom">Market Metrics of {{$nombre}}</h3>-->
                        <div class="mt-5">
                            <article class="blog-post mb-5">
                                <h3 class="pb-4 mb-4 fst-italic border-bottom">Median Price</h3>
                                <canvas id="medianPriceChart" height="120"></canvas>
                            </article>
                            <article class="blog-post mb-5">
                                <h3 class="pb-4 mb-4 fst-italic border-bottom">Sales Inventary</h3>
                                <canvas id="inventoryChart" height="140"></canvas>
                            </article>
                        </div>
                        <!-- <article class="blog-post">
                <h2 class="display-5 link-body-emphasis mb-1">Price Changes</h2>
                <nav class="blog-pagination" aria-label="Pagination">
                    <canvas id="priceChangesChart" height="120"></canvas>
                </nav>
            </article> -->
                    </div>
                    <div id="estachido" class="col-md-4">
                        <div class="position-sticky" style="top: 4.5rem">
                            <div class="p-4 mb-3 bg-body-tertiary rounded">
                                <h4 class="fst-italic">About</h4>
                                <p class="mb-0">
                                    This application allows you to explore and analyze the real estate market of the selected city. We aim to collect and display key information about prices, inventory, and market trends to help you make informed decisions, whether you are a buyer, seller, or simply interested in understanding the sector's behavior in your area.</p>
                            </div>
                            <div>
                                <h4 class="fst-italic">Recent Real State posts</h4>
                                <ul class="list-unstyled">
                                    <li>
                                        <a
                                            class="d-flex flex-column flex-lg-row gap-3 align-items-start align-items-lg-center py-3 link-body-emphasis text-decoration-none border-top"
                                            href="#">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="96" height="96" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <!-- Techo -->
                                                <path d="M3 10.5L12 3l9 7.5" />
                                                <!-- Cuerpo de la casa -->
                                                <path d="M5 10v10h14V10" />
                                                <!-- Puerta -->
                                                <path d="M9 20v-6h6v6" />
                                                <title>House (outline)</title>
                                            </svg>

                                            <div class="col-lg-8">
                                                <h6 class="mb-0">House in new york</h6>
                                                <small class="text-body-secondary">September 15, 2025</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="d-flex flex-column flex-lg-row gap-3 align-items-start align-items-lg-center py-3 link-body-emphasis text-decoration-none border-top"
                                            href="#">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="96" height="96" aria-hidden="true" fill="currentColor">
                                                <path d="M12 3 3 10.5V21a1 1 0 0 0 1 1h5v-6h6v6h5a1 1 0 0 0 1-1V10.5L12 3z" />
                                                <title>House (solid)</title>
                                            </svg>

                                            <div class="col-lg-8">
                                                <h6 class="mb-0">House Chicago</h6>
                                                <small class="text-body-secondary">September 14, 2025</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="d-flex flex-column flex-lg-row gap-3 align-items-start align-items-lg-center py-3 link-body-emphasis text-decoration-none border-top"
                                            href="#">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="96" height="96" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                <!-- Volumen -->
                                                <rect x="4" y="3" width="16" height="18" rx="2" ry="2" />
                                                <!-- Ventanas -->
                                                <path d="M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2" />
                                                <!-- Puerta -->
                                                <rect x="10.5" y="17" width="3" height="4" fill="currentColor" stroke="none" />
                                                <title>Apartment Building</title>
                                            </svg>

                                            <div class="col-lg-8">
                                                <h6 class="mb-0">
                                                    House Los Angeles totally modern and new
                                                </h6>
                                                <small class="text-body-secondary">September 13, 2025</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

    </main>

    <footer class="mt-auto text-white-50">
        <p>
            <a href="https://realtycandy.com/" class="text-white">RealtyCandy</a>
            Test Project by <a href="https://www.linkedin.com/in/german-omar-trevizo" class="text-white">German Trevizo</a>.
        </p>
    </footer>





</body>

<script>
    // ================================
    // 1) Datos desde Laravel (Blade)
    // ================================
    // Usamos los nombres que se mandaron en el return del controller.
    const eventPrices = @json($precios ?? []);
    const forSaleInv = @json($ventas ?? []);
    // const priceChanges = @json($inventario ?? []);
    //   const marketLabel = @json($marketLabel ?? null);

    //probamos que llegan los datos
    console.log('housingStock:', eventPrices);
    console.log('eventPrices:', forSaleInv);
    console.log('eventPrices:', priceChanges);
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ================================
    // 2) Utilidades de formato/seguridad
    // ================================
    // Convierte a número (si viniera string) o deja null.
    const num = v => (v == null ? null : Number(v));
    // Formato dinero para ejes/tooltips.
    const money = v => v == null ? '—' : Number(v).toLocaleString('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0
    });
    // Enteros con separador de miles.
    const intf = v => v == null ? '—' : Number(v).toLocaleString('en-US');
    // Orden cronológico (algunos endpoints regresan “más reciente primero”).
    const byDateAsc = (a, b) => new Date(a.date) - new Date(b.date);
    // Convierte snake_case → “Title Case” para etiquetas bonitas.
    const title = k => (k || '').replace(/_/g, ' ').replace(/\b\w/g, m => m.toUpperCase());

    // ==========================================
    // 3) Gráfica #1: Median sale + Median $/ft²
    // ==========================================
    (function renderMedianPriceChart() {
        // Aseguramos array y orden cronológico.
        const items = (eventPrices.items || []).slice().sort(byDateAsc);

        // Labels del eje X (fechas mensuales).
        const labels = items.map(i => i.date);

        // Serie A: Mediana de precio de ventas (USD).
        const medianSale = items.map(i => num(i?.price?.median?.sales));

        // Serie B: Mediana $/ft² de ventas (unidades distintas → 2º eje).
        const medianPsf = items.map(i => num(i?.price_per_square_foot?.median?.sales));

        const ctx = document.getElementById('medianPriceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'Median sale price',
                        data: medianSale,
                        tension: .35, // curva suave
                        pointRadius: 0, // sin puntos para estilo limpio
                        borderWidth: 2,
                        spanGaps: true // si hay nulls, no “une” con salto falso
                    },
                    {
                        label: 'Median $/ft² (sales)',
                        data: medianPsf,
                        tension: .35,
                        pointRadius: 0,
                        borderWidth: 2,
                        spanGaps: true,
                        yAxisID: 'y1' // segundo eje, distinta unidad
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            // Formateamos según unidad
                            label: (c) => {
                                const lbl = c.dataset.label || '';
                                const v = c.parsed.y;
                                if (lbl.includes('ft²')) return `${lbl}: ${v?.toLocaleString()} $/ft²`;
                                return `${lbl}: ${money(v)}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 0,
                            autoSkip: true
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'USD'
                        },
                        ticks: {
                            callback: v => money(v)
                        }
                    },
                    y1: {
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        title: {
                            display: true,
                            text: '$/ft²'
                        }
                    }
                }
            }
        });
    })();

    // ====================================================
    // 4) Gráfica #2: Inventario en venta (for_sale_inventory)
    // ====================================================
    (function renderInventoryChart() {
        const items = (forSaleInv.items || []).slice().sort(byDateAsc);
        if (!items.length) return;

        const labels = items.map(i => i.date);

        // Este endpoint puede variar en sus columnas. Detectamos numéricas automáticamente.
        const sample = items[0] || {};
        const numericKeys = Object.keys(sample).filter(k => k !== 'date' && typeof sample[k] === 'number');

        // Si existen estas “claves preferidas”, las usamos; si no, graficamos todas las numéricas.
        const preferred = ['active_listings', 'new_listings', 'pending_listings', 'sold_listings', 'median_days_on_market'];
        const keys = preferred.filter(k => numericKeys.includes(k)).length ? preferred.filter(k => numericKeys.includes(k)) : numericKeys;

        const datasets = keys.map(key => ({
            label: title(key),
            data: items.map(i => num(i?.[key])),
            tension: .3,
            pointRadius: 0,
            borderWidth: 2,
            spanGaps: true
        }));

        const ctx = document.getElementById('inventoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: c => `${c.dataset.label}: ${intf(c.parsed.y)}`
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 0,
                            autoSkip: true
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Unidades'
                        },
                        ticks: {
                            callback: v => intf(v)
                        }
                    }
                }
            }
        });
    })();
</script>

<!-- <script>
    // ====================================================================
    // 5) Gráfica #3: Cambios de precio (for_sale_inventory_price_changes)
    // ====================================================================
    (function renderPriceChangesChart() {
        const items = (priceChanges.items || []).slice().sort(byDateAsc);
        if (!items.length) return;

        const labels = items.map(i => i.date);

        // Igual que arriba, priorizamos claves típicas y si no existen, graficamos todas las numéricas.
        const sample = items[0] || {};
        const numericKeys = Object.keys(sample).filter(k => k !== 'date' && typeof sample[k] === 'number');
        const preferred = ['price_increases', 'price_decreases']; // las más comunes en este endpoint
        const keys = preferred.filter(k => numericKeys.includes(k)).length ? preferred.filter(k => numericKeys.includes(k)) : numericKeys;

        const datasets = keys.map(key => ({
            label: title(key),
            data: items.map(i => num(i?.[key])),
            tension: .3,
            pointRadius: 0,
            borderWidth: 2,
            spanGaps: true
        }));

        const ctx = document.getElementById('priceChangesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: c => `${c.dataset.label}: ${intf(c.parsed.y)}`
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 0,
                            autoSkip: true
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Cambios de precio'
                        },
                        ticks: {
                            callback: v => intf(v)
                        }
                    }
                }
            }
        });
    })();
</script>
-->

<!-- <script>
    // ====== Helpers de formato ======

    // Formatea dólares en tooltips y ejes
    const fmtMoney = v =>
        v == null ? '—' : v.toLocaleString('en-US', {
            style: 'currency',
            currency: 'USD',
            maximumFractionDigits: 0
        });

    // Formatea números grandes con separadores (para inventario)
    const fmtInt = v =>
        v == null ? '—' : Number(v).toLocaleString('en-US');

    // Convierte a número seguro (por si vienen strings)
    const n = v => (v == null ? null : Number(v));

    // ====== 1) Normalizamos y ordenamos por fecha ======
    // (Chart.js necesita arrays alineados a labels)

    // a) Precios por evento (usaremos la mediana de "sales" para la línea de Median Sale Price)
    const pricesItems = (eventPrices.items || [])
        // algunos endpoints regresan orden más reciente primero; garantizamos cronología
        .slice().sort((a, b) => new Date(a.date) - new Date(b.date));

    // Labels para la gráfica de precio mediano (YYYY-MM-01)
    const priceLabels = pricesItems.map(i => i.date);

    // Serie: Mediana de precio de ventas (USD)
    const medianSaleSeries = pricesItems.map(i => n(i?.price?.median?.sales));

    // (opcional) Serie mediana $/ft² de ventas
    const medianPsfSeries = pricesItems.map(i => n(i?.price_per_square_foot?.median?.sales));

    // b) Inventario (housing_stock): total y por tipo
    const stockItems = (housingStock.items || [])
        .slice().sort((a, b) => new Date(a.date) - new Date(b.date));

    const stockLabels = stockItems.map(i => i.date);
    const sfSeries = stockItems.map(i => n(i?.single_family)); // casas unifamiliares
    const condoSeries = stockItems.map(i => n(i?.condo)); // condominios
    const thSeries = stockItems.map(i => n(i?.townhouse)); // townhouses
    const otherSeries = stockItems.map(i => n(i?.other)); // otros
    const allSeries = stockItems.map(i => n(i?.all_properties)); // inventario total

    // ====== 2) Construimos las gráficas con Chart.js ======

    // A) Línea: Median Sale Price (trend)
    const ctx1 = document.getElementById('medianSaleChart').getContext('2d');
    const medianSaleChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: priceLabels, // eje X (fechas)
            datasets: [{
                    label: 'Median sale price',
                    data: medianSaleSeries, // valores Y
                    tension: 0.35, // suaviza la curva
                    spanGaps: true, // si hay nulls, salta el tramo
                    pointRadius: 0, // puntos sin marcador (línea limpia)
                    borderWidth: 2
                },

                {
                    label: 'Median $/ft² (sales)',
                    data: medianPsfSeries,
                    tension: 0.35,
                    spanGaps: true,
                    pointRadius: 0,
                    borderWidth: 2,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        // Formatea cada tooltip según la serie
                        label: ctx => {
                            const lbl = ctx.dataset.label || '';
                            const v = ctx.parsed.y;
                            if (lbl.includes('ft²')) return `${lbl}: ${v?.toLocaleString()} $/ft²`;
                            return `${lbl}: ${fmtMoney(v)}`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 0,
                        autoSkip: true
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'USD'
                    },
                    ticks: {
                        callback: v => fmtMoney(v) // eje Y en formato moneda
                    }
                },
                y1: { // Si activas el dataset de $/ft²
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    },
                    title: {
                        display: true,
                        text: '$/ft²'
                    }
                }
            }
        }
    });

    // B) Línea múltiple: Inventario (stock) por tipo + total
    const ctx2 = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: stockLabels,
            datasets: [{
                    label: 'All properties',
                    data: allSeries,
                    tension: 0.3,
                    pointRadius: 0,
                    borderWidth: 2
                },
                {
                    label: 'Single family',
                    data: sfSeries,
                    tension: 0.3,
                    pointRadius: 0,
                    borderWidth: 2
                },
                {
                    label: 'Condo',
                    data: condoSeries,
                    tension: 0.3,
                    pointRadius: 0,
                    borderWidth: 2
                },
                {
                    label: 'Townhouse',
                    data: thSeries,
                    tension: 0.3,
                    pointRadius: 0,
                    borderWidth: 2
                },
                {
                    label: 'Other',
                    data: otherSeries,
                    tension: 0.3,
                    pointRadius: 0,
                    borderWidth: 2
                },
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${fmtInt(ctx.parsed.y)}`
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 0,
                        autoSkip: true
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Unidades en inventario'
                    },
                    ticks: {
                        callback: v => fmtInt(v)
                    }
                }
            }
        }
    });
</script>
            -->


</html>