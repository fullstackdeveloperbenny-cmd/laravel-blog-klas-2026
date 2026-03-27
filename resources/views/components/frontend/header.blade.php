<header class="header-area">
    <div class="top-header">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="breaking-news-area">
                        <h5 class="breaking-news-title">Breaking news</h5>
                        <div id="breakingNewsTicker" class="ticker">
                            <ul>
                                <li><a href="{{ route('frontend.posts.index') }}">Welkom op onze Laravel blogfrontend.</a></li>
                                <li><a href="{{ route('frontend.posts.index') }}">Nieuwe artikels verschijnen hier automatisch.</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="stock-news-area">
                        <div id="stockNewsTicker" class="ticker">
                            <ul>
                                <li>
                                    <div class="single-stock-report">
                                        <div class="stock-values">
                                            <span>EUR/USD</span>
                                            <span>1.0842</span>
                                        </div>
                                        <div class="stock-index plus-index">
                                            <h4>+0.12%</h4>
                                        </div>
                                    </div>
                                    <div class="single-stock-report">
                                        <div class="stock-values">
                                            <span>BTC/USD</span>
                                            <span>67,420</span>
                                        </div>
                                        <div class="stock-index plus-index">
                                            <h4>+2.4%</h4>
                                        </div>
                                    </div>
                                    <div class="single-stock-report">
                                        <div class="stock-values">
                                            <span>AEX</span>
                                            <span>873.5</span>
                                        </div>
                                        <div class="stock-index minus-index">
                                            <h4>-0.8%</h4>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="middle-header">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="logo-area">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('frontend/gazette/img/core-img/logo.png') }}"
                                 alt="{{ config('app.name') }}">
                        </a>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="header-advert-area">
                        <img src="{{ asset('frontend/gazette/img/bg-img/top-advert.png') }}" alt="advertentie">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-header">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="main-menu">
                        <nav class="navbar navbar-expand-lg">
                            <button class="navbar-toggler" type="button"
                                    data-toggle="collapse" data-target="#gazetteMenu"
                                    aria-controls="gazetteMenu" aria-expanded="false">
                                <i class="fa fa-bars"></i> Menu
                            </button>

                            <div class="collapse navbar-collapse" id="gazetteMenu">
                                <ul class="navbar-nav mr-auto">

                                    {{-- Home --}}
                                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                                    </li>

                                    {{-- Posts --}}
                                    <li class="nav-item {{ request()->routeIs('frontend.posts.*') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('frontend.posts.index') }}">Posts</a>
                                    </li>

                                    {{-- Categorieën dropdown --}}
                                    <li class="nav-item dropdown {{ request()->routeIs('frontend.categories.*') ? 'active' : '' }}">
                                        <a class="nav-link dropdown-toggle" href="#"
                                           id="categoriesDropdown" role="button"
                                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Categorieën
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
                                            @forelse($navCategories ?? [] as $cat)
                                                <a class="dropdown-item"
                                                   href="{{ route('frontend.categories.show', $cat) }}">
                                                    {{ $cat->name }}
                                                </a>
                                            @empty
                                                <span class="dropdown-item text-muted">Geen categorieën</span>
                                            @endforelse
                                        </div>
                                    </li>

                                    {{-- About --}}
                                    <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('about') }}">About</a>
                                    </li>

                                    {{-- Contact --}}
                                    <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                                    </li>

                                    {{-- Backend enkel voor ingelogde gebruikers --}}
                                    @auth
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('backend.dashboard') }}">Dashboard</a>
                                        </li>
                                    @endauth

                                </ul>

                                {{-- Zoekbalk: GET naar posts index, zoekterm = q --}}
                                <div class="header-search-form mr-auto">
                                    <form action="{{ route('frontend.posts.index') }}" method="GET">
                                        <input
                                            type="search"
                                            name="q"
                                            value="{{ request('q') }}"
                                            placeholder="Zoek een artikel..."
                                            id="search"
                                        >
                                    </form>
                                </div>

                                <div id="searchbtn">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
