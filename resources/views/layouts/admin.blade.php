<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Panel Internal') – WBS Kota Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg: #F4F7FB;
            --card: #ffffff;
            --line: #D9E2EC;
            --text: #14263B;
            --muted: #53667A;
            --blue: #00559B;
            --blue-d: #003F75;
            --tint: #E6F0FA;
            --green: #0E8A4B;
            --green-t: #E3F5EA;
            --red: #B3261E;
            --red-t: #FCE8E6;
            --navy: #0B2545;
            --head: #EEF3F9;
            color-scheme: light;
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #0B1522; --card: #14243A; --line: #26405C; --text: #E6EDF5; --muted: #9DB0C4;
                --blue: #5AAEF5; --blue-d: #3C93E0; --tint: #163554; --green: #4CCB8B; --green-t: #12372B;
                --red: #FF8A80; --red-t: #3A1B1D; --head: #112238; color-scheme: dark;
            }
        }
        :root[data-theme="dark"] {
            --bg: #0B1522; --card: #14243A; --line: #26405C; --text: #E6EDF5; --muted: #9DB0C4;
            --blue: #5AAEF5; --blue-d: #3C93E0; --tint: #163554; --green: #4CCB8B; --green-t: #12372B;
            --red: #FF8A80; --red-t: #3A1B1D; --head: #112238; color-scheme: dark;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font: 15px/1.6 "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .side {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            background: var(--navy);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 30;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -.01em;
        }
        .menu { flex: 1; overflow-y: auto; padding: 16px 12px; }
        .menu a {
            display: block;
            position: relative;
            padding: 10px 14px;
            margin-bottom: 2px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #C9DBEE;
        }
        .menu a:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .menu a.on { background: rgba(255, 255, 255, .14); color: #fff; }
        .menu a.on::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 8px;
            bottom: 8px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: #4CCB8B;
        }
        .menu h6 { margin: 22px 14px 8px; font-size: 12px; font-weight: 700; color: #8FA9C4; }
        .menu .sep { border-top: 1px solid rgba(255, 255, 255, .1); margin: 14px 0; }
        .me { padding: 16px 18px; border-top: 1px solid rgba(255, 255, 255, .1); }
        .me b { display: block; font-size: 14px; line-height: 1.35; }
        .me span { font-size: 13px; color: #7FE0A9; font-weight: 600; }
        .out {
            width: 100%;
            margin-top: 12px;
            font: inherit;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, .35);
            border-radius: 10px;
            padding: 9px;
            cursor: pointer;
        }
        .out:hover { background: #B3261E; border-color: #B3261E; }
        .main { margin-left: 260px; min-height: 100vh; }
        .top {
            position: sticky;
            top: 0;
            z-index: 5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            height: 64px;
            padding: 0 32px;
            background: color-mix(in srgb, var(--card) 92%, transparent);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }
        .crumb { font-size: 14px; color: var(--muted); }
        .crumb a { color: var(--blue); font-weight: 600; }
        .find {
            width: 280px;
            max-width: 100%;
            font: inherit;
            font-size: 14px;
            padding: 9px 14px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            background: var(--bg);
            color: var(--text);
        }
        .find:focus { border-color: var(--blue); outline: none; box-shadow: 0 0 0 3px var(--tint); }
        .pg { padding: 32px; max-width: 1500px; }
        @media (max-width: 900px) {
            .side { position: static; width: auto; }
            .menu { display: flex; flex-wrap: wrap; gap: 4px; padding: 12px; }
            .menu h6, .menu .sep { display: none; }
            .menu a { margin: 0; }
            .menu a.on::before { display: none; }
            .me { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
            .out { width: auto; margin: 0; padding: 9px 18px; }
            .main { margin-left: 0; }
            .top { position: static; padding: 0 18px; }
            .pg { padding: 22px 18px; }
            .find { width: 200px; }
        }
    </style>
</head>
<body>
    <aside class="side">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo-bandung.png') }}" alt="Logo Pemerintah Kota Bandung" class="w-10 h-10 object-contain flex-none">
            <span>WBS Kota Bandung</span>
        </a>

        <nav class="menu" aria-label="Menu admin">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'on' : '' }}">Daftar Laporan</a>

            @if (!auth()->user()->isInspektur())
                <h6>Manajemen</h6>
                <a href="{{ route('admin.content.faqs') }}" class="{{ request()->routeIs('admin.content.*') ? 'on' : '' }}">Konten (FAQ &amp; Kontak)</a>
                <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'on' : '' }}">Pesan &amp; Template</a>
                <a href="{{ route('admin.opds.index') }}" class="{{ request()->routeIs('admin.opds.*') ? 'on' : '' }}">Master OPD</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">Pengguna &amp; Role</a>
            @endif

            <div class="sep"></div>
            <a href="{{ route('public.home') }}" target="_blank">Halaman Publik &#8599;</a>
        </nav>

        <div class="me">
            <div>
                <b>{{ auth()->user()->name }}</b>
                <span>{{ auth()->user()->role?->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="out">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="top">
            <div class="crumb">
                @yield('breadcrumb')
            </div>
            <form method="GET" action="{{ route('admin.reports.index') }}">
                <input class="find" type="search" name="search" value="{{ request('search') }}" placeholder="Cari laporan…" aria-label="Cari">
            </form>
        </div>

        <div class="pg">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-xl text-sm font-medium" style="background: var(--green-t); color: var(--green);">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-xl text-sm font-medium" style="background: var(--red-t); color: var(--red);">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
