<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'User - IT Helpdesk Gateway')</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fb;
            color: #1f2937;
            min-height: 100vh;
        }

        .header {
            background: #ffffff;
            min-height: 82px;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-text h1 {
            font-size: 19px;
            color: #1e3a8a;
            margin-bottom: 4px;
        }

        .brand-text p {
            font-size: 12px;
            color: #64748b;
        }

        .user-navigation {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-navigation a {
            text-decoration: none;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 8px;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .user-navigation a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .user-navigation a.active {
            background: #dbeafe;
            color: #2563eb;
        }

        .user-account {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .user-account-name {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .user-account-role {
            font-size: 12px;
            color: #64748b;
        }

        .logout-btn {
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .logout-btn:hover {
            background: #fecaca;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px 24px;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 3px;
        }

        @media (max-width: 900px) {
            .header {
                flex-wrap: wrap;
                padding: 14px 20px;
                gap: 14px;
            }

            .user-navigation {
                order: 3;
                width: 100%;
                justify-content: center;
                border-top: 1px solid #e5e7eb;
                padding-top: 10px;
            }
        }

        @media (max-width: 600px) {
            .header {
                padding: 12px 16px;
            }

            .brand img {
                width: 40px;
                height: 40px;
            }

            .brand-text h1 {
                font-size: 16px;
            }

            .brand-text p {
                font-size: 11px;
            }

            .user-account {
                gap: 10px;
            }

            .user-account-name {
                font-size: 12px;
            }

            .logout-btn {
                padding: 8px 10px;
                font-size: 12px;
            }

            .user-navigation a {
                font-size: 13px;
                padding: 9px 12px;
            }

            .container {
                padding: 22px 15px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>

    @yield('styles')
</head>

<body>

    <header class="header">

        <div class="brand">
            <img src="{{ asset('images/gateway-logo.webp') }}" alt="Gateway Logo">

            <div class="brand-text">
                <h1>IT Helpdesk Gateway</h1>
                <p>Layanan Bantuan IT Karyawan</p>
            </div>
        </div>

        <nav class="user-navigation">
            <a href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ \Illuminate\Support\Facades\Route::has('tickets.history') ? route('tickets.history') : route('tickets.index') }}"
                class="{{ request()->routeIs('tickets.history') ? 'active' : '' }}">
                Riwayat Tiket
            </a>
        </nav>

        <div class="user-account">

            <div>
                <div class="user-account-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="user-account-role">
                    Karyawan
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </div>

    </header>

    <main class="container">
        @yield('content')
        @yield('scripts')
    </main>

</body>
</html>
