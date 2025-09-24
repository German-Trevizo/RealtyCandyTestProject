<!doctype html>
<html lang="en" class="h-100" data-bs-theme="dark">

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
        href="https://getbootstrap.com/docs/5.3/examples/cover/" />



    <link href="{{ asset('/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{asset('/css/cover.css')}}" rel="stylesheet" />

    <script src="{{asset('/bootstrap/js/bootstrap.bundle.min.js')}}"></script>


    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js" defer></script>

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

<body class="d-flex h-100 text-center text-bg-dark">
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
        <main class="px-3">
            <h1>Find your Market</h1>
            <p class="lead">
                This page allows you to search for markets using the Parcl Labs API and Laravel. Enter the city you want to explore to discover available markets and detailed information.</p>

            <!-- <form  action="/search/market" class="d-flex" role="search" method="POST">  -->
            <form action="#" enctype="multipart/form-data" class="d-flex" autocomplete="off" role="search" method="POST">
                @csrf
                <input name="lsearch" id="lsearch" class="form-control me-2" type="search" placeholder="Market Search"> </input>

            </form>
            </form>

        </main>
        <footer class="mt-auto text-white-50">
            <p>
                <a href="https://realtycandy.com/" class="text-white">RealtyCandy</a>
                Test Project by <a href="https://www.linkedin.com/in/german-omar-trevizo" class="text-white">German Trevizo</a>.
            </p>
        </footer>
    </div>

    <script
        src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>


    <script type="text/javascript">
        var path = "{{ route('autocomplete') }}";
        $("#lsearch").autocomplete({
            delay: 250,
            minLength: 2,
            autoFocus: true,
            source: function(request, response) {
                $.ajax({
                    url: path,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function(names) {
                        response(names);
                        console.log(names);
                    }
                });
            },
            select: function(event, ui) {
                $('#lsearch').val(ui.item.label);
                window.location.href = "/search/detail/" + ui.item.value + "/" + ui.item.label;
                return false;
            }
        });
    </script>

</body>

</html>