<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('pagename', 'CCR2') | CCR2</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('vendors/simplebar/simplebar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" id="style-default">
    <link rel="stylesheet" href="{{ asset('assets/css/user.min.css') }}" id="user-style-default">

    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script>
        window.config.set({
            phoenixIsNavbarVerticalCollapsed: true
        });
        document.documentElement.classList.add('navbar-vertical-collapsed');
    </script>
</head>
<body>
    <main class="main" id="top">
        <nav class="navbar navbar-vertical navbar-expand-lg">
            <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
                <div class="navbar-vertical-content">
                    <ul class="navbar-nav flex-column" id="navbarVerticalNav">
                        <li class="nav-item">
                            <div class="nav-item-wrapper">
                                <a class="nav-link label-1 {{ request()->routeIs('ccr.index') ? 'active' : '' }}" href="{{ route('ccr.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon">
                                            <span data-feather="home"></span>
                                        </span>
                                        <span class="nav-link-text-wrapper">
                                            <span class="nav-link-text">CCR2</span>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="navbar-vertical-footer">
                <button class="btn navbar-vertical-toggle border-0 fw-semi-bold w-100 white-space-nowrap d-flex align-items-center" type="button">
                    <span data-feather="chevrons-left" class="fs-0"></span>
                    <span class="navbar-vertical-footer-text ms-2">Collapsed View</span>
                </button>
            </div>
        </nav>

        <nav class="navbar navbar-top fixed-top navbar-expand" id="navbarDefault">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="navbar-logo">
                    <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation">
                        <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
                    </button>
                    <a class="navbar-brand me-1 me-sm-3" href="{{ route('ccr.index') }}">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('image/ceals-logo.png') }}" alt="C&EALS" width="170">
                        </div>
                    </a>
                </div>

                <ul class="navbar-nav navbar-nav-icons flex-row align-items-center">
                    <li class="nav-item me-3">
                        <span class="text-700 fw-semi-bold">{{ auth()->user()?->USERID }}</span>
                    </li>
                    <li class="nav-item">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-phoenix-secondary d-flex align-items-center" type="submit">
                                <span class="me-2" data-feather="log-out"></span>Sign out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="content ps-3 pt-9">
            <h4 class="text-end d-none d-sm-block mb-0 text-1100 pt-2">Complimentary Copy Request 2</h4>

            <div class="row gy-3 mb-0 justify-content-between">
                <div class="col-md-9 col-auto">
                    <h2 class="mb-2 text-1100">@yield('pagename', 'CCR2')</h2>
                </div>
            </div>

            <div class="mb-6">
                @yield('content')
            </div>

            <footer class="footer position-absolute">
                <div class="row g-0 justify-content-between align-items-center h-100">
                    <div class="col-12 col-sm-auto text-center">
                        <p class="mb-0 mt-2 mt-sm-0 text-900">Complimentary Copy Request 2</p>
                    </div>
                    <div class="col-12 col-sm-auto text-center">
                        <p class="mb-0 text-600">v2.0.0</p>
                    </div>
                </div>
            </footer>
        </div>
    </main>

    <script src="{{ asset('vendors/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('vendors/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/phoenix.js') }}"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>
