<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Surat</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f9f9f9;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        aside {
            width: 220px;
            background: #343a40;
            color: #fff;
            padding: 20px 15px;
        }

        aside h3 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 18px;
            text-align: center;
            font-weight: 600;
            letter-spacing: 1px;
            color: #f8f9fa;
        }

        aside ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        aside ul li {
            margin-bottom: 12px;
        }

        aside ul li a {
            display: block;
            padding: 10px 14px;
            background: #495057;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s ease, transform 0.2s ease;
            font-size: 14px;
        }

        aside ul li a:hover {
            background: #17a2b8;
            transform: translateX(4px);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 30px;
            background: #fff;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        <aside>
            <h3>Menu</h3>
            <ul>
                <li><a href="{{ url('/') }}">Arsip Surat</a></li>
                <li><a href="{{ route('kategori.index') }}">Kategori Surat</a></li>
                <li><a href="{{ url('/about') }}">About</a></li>
            </ul>
        </aside>

        {{-- Main Content --}}
        <main>
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>

</html>