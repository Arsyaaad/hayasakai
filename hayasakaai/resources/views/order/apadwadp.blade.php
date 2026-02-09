<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pyro Shop | Menjual Kebutuhan Elektronik Seperti,Komputer, PC Rakitan, Komponen Komputer, Laptop, Dsb.</title>
    <link rel="icon" href="images/logo.png" type="image/gif" />

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#!">Pyro Shop</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{ route('index_product') }}">Product</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{ route('show_cart') }}">Cart</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{ route('index_order') }}">Order</a></li>
                    </ul>
                    <ul></ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul>
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else
                        
                    <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                @if (Auth::user()->is_admin)
                                @else
                                @endif
                                <a class="dropdown-item" href="{{ route('show_profile') }}">
                                    Profile
                                    @if (Auth::user()->is_admin)
                                @else
                                @endif
                                    <a class="dropdown-item" href="{{ route('create_product') }}">
                                    ADD PRODUCT
                                    
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                            </div>
                        </li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                            </form>
                            </ul>
                        </li>
                </div>
            </div>
        </nav>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>