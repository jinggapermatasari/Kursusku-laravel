<header class="kursusku-navbar">

    <style>
        .kursusku-navbar {
            width: 100%;
            min-height: 78px;
            background: #800020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 5%;
            gap: 25px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 5px 18px rgba(89, 0, 24, .12);
            font-family: 'Inter', sans-serif;
        }

        .kursusku-navbar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .kursusku-navbar .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: white;
            color: #800020;
            display: grid;
            place-items: center;
            font-size: 25px;
            font-weight: 800;
        }

        .kursusku-navbar .brand-name {
            color: white;
            font-size: 21px;
            font-weight: 800;
        }

        .kursusku-navbar .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 17px;
            flex-wrap: wrap;
        }

        .kursusku-navbar .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .kursusku-navbar .nav-links a:hover,
        .kursusku-navbar .nav-links a.active {
            color: #ffdce5;
        }

        .kursusku-navbar .nav-button {
            padding: 11px 15px;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 30px;
        }

        .kursusku-navbar .nav-button:hover,
        .kursusku-navbar .nav-button.active {
            background: white;
            color: #800020 !important;
        }

        .kursusku-navbar .nav-cta {
            background: white;
            color: #800020 !important;
            padding: 13px 19px;
            border-radius: 30px;
        }

        .kursusku-navbar .nav-cta:hover {
            background: #ffe9ef;
        }

        .kursusku-navbar .nav-logout {
            border: 1px solid rgba(255,255,255,.7);
            background: transparent;
            color: white;
            padding: 11px 17px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .kursusku-navbar .nav-logout:hover {
            background: white;
            color: #800020;
        }

        @media (max-width: 1100px) {
            .kursusku-navbar {
                flex-wrap: wrap;
            }

            .kursusku-navbar .nav-links {
                justify-content: flex-start;
                gap: 12px;
            }
        }

        @media (max-width: 700px) {
            .kursusku-navbar {
                padding: 14px 4%;
            }

            .kursusku-navbar .nav-links {
                width: 100%;
                overflow-x: auto;
                flex-wrap: nowrap;
                justify-content: flex-start;
                padding: 5px 0;
            }

            .kursusku-navbar .nav-links a {
                font-size: 12px;
            }
        }
    </style>

    <!-- LOGO -->
    <a href="{{ route('home') }}" class="brand">
        <div class="brand-icon">K</div>
        <div class="brand-name">KursusKu</div>
    </a>

    <nav class="nav-links">

        <!-- BERANDA -->
        <a href="{{ route('home') }}"
           class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Beranda
        </a>

        <!-- KURSUS -->
        @auth
            @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Kursus
                </a>
            @else
                <a href="{{ route('home') }}#kursus">
                    Kursus
                </a>
            @endif
        @else
            <a href="{{ route('home') }}#kursus">
                Kursus
            </a>
        @endauth

        <!-- TENTANG -->
        <a href="{{ route('home') }}#tentang">
            Tentang
        </a>

        <!-- KEUNGGULAN -->
        <a href="{{ route('home') }}#keunggulan">
            Keunggulan
        </a>

        <!-- PENDAFTARAN -->
        <a href="{{ route('enrollments.create') }}">
            Pendaftaran
        </a>

        <!-- MULAI BELAJAR -->
        <a href="{{ route('belajar') }}" class="nav-cta">
            Mulai Belajar ↗
        </a>

        @auth

            <!-- PROFIL -->
            <a href="{{ route('profile') }}"
               class="nav-button {{ request()->routeIs('profile') ? 'active' : '' }}">
                Profil
            </a>

            @if(in_array(auth()->user()->role, ['admin', 'operator']))

                <!-- DATA PESERTA -->
                <a href="{{ route('participants.index') }}"
                   class="nav-button {{ request()->routeIs('participants.*') ? 'active' : '' }}">
                    Data Peserta
                </a>

                <!-- AUDIT LOG -->
                <a href="{{ route('audit-logs.index') }}"
                   class="nav-button {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    Audit Log
                </a>

            @endif

            <!-- LOGOUT -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-logout">
                    Logout
                </button>
            </form>

        @else

            <!-- LOGIN -->
            <a href="{{ route('login') }}" class="nav-button">
                Login
            </a>

        @endauth

    </nav>

</header>
