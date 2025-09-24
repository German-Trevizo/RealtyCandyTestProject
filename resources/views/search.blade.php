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
                            <a class="nav-link fw-bold py-1 px-0" href="/details">Contact</a>
                        </nav>
                    </div>
                </header>
            </div>
        </div>
    </nav>
    <main class="container">
        <div class="album py-5">
            <div class="container">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

                    @foreach(($consulta['items'] ?? []) as $it)
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <p class="card-text">Lugar: {{ $it['name'] ?? 'N/A' }}</p>
                                <p class="card-text">Estado: {{ $it['state_abbreviation'] ?? 'N/A' }}</p>
                                <p class="card-text">Location: {{ $it['location_type'] ?? 'N/A' }}</p>
                                <p class="card-text">Población: {{ number_format($it['total_population'] ?? 0) }}</p>
                                <p class="card-text">Ingreso medio: ${{ number_format($it['median_income'] ?? 0) }}</p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a
                                            href="search/detail/{{ $it['parcl_id'] ?? '' }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="btn btn-primary btn-sm">
                                            Ver más
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                                <th>Tipo</th>
                                <th>Población</th>
                                <th>Ingreso medio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($consulta['items'] ?? [] as $it)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $it['name'] ?? 'N/A' }}</td>
                                <td>{{ $it['state_abbreviation'] ?? 'N/A' }}</td>
                                <td>{{ $it['location_type'] ?? 'N/A' }}</td>
                                <td>{{ number_format($it['total_population'] ?? 0) }}</td>
                                <td>{{ number_format($it['median_income'] ?? 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{dd($consulta)}}
                </div>
            </div>
        </div>


        <div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column">
            <footer class="mt-auto text-white-50">
                <p>
                    <a href="https://realtycandy.com/" class="text-white">RealtyCandy</a>
                    Test Project by <a href="https://www.linkedin.com/in/german-omar-trevizo" class="text-white">German Trevizo</a>.
                </p>
            </footer>
        </div>
</body>

</html>