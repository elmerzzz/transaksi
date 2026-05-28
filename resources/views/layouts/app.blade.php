<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIK Transaksi')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --surface: #ffffff;
            --surface-muted: #eef2f7;
            --line: #d8e0ea;
            --text: #172033;
            --muted: #64748b;
            --primary: #0f766e;
            --primary-dark: #115e59;
            --danger: #b91c1c;
            --danger-soft: #fee2e2;
            --success: #166534;
            --success-soft: #dcfce7;
            --warning-soft: #fef3c7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            letter-spacing: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar-inner,
        .container {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .topbar-inner {
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .nav a {
            border: 1px solid transparent;
            border-radius: 8px;
            color: var(--muted);
            font-weight: 600;
            padding: 9px 12px;
        }

        .nav a.active,
        .nav a:hover {
            background: var(--surface-muted);
            border-color: var(--line);
            color: var(--text);
        }

        .container {
            padding: 28px 0 40px;
        }

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 28px;
            line-height: 1.2;
            margin: 0 0 6px;
        }

        .lead {
            color: var(--muted);
            margin: 0;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }

        .panel-body {
            padding: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        th,
        td {
            border-bottom: 1px solid var(--line);
            padding: 12px 14px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--surface-muted);
            color: var(--muted);
            font-size: 13px;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .button {
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-weight: 700;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .button.primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .button.primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .button.danger {
            background: var(--danger-soft);
            border-color: #fecaca;
            color: var(--danger);
        }

        .form-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 7px;
        }

        input,
        select,
        textarea {
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--text);
            font: inherit;
            min-height: 42px;
            padding: 9px 10px;
            width: 100%;
        }

        textarea {
            min-height: 96px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 16px;
            padding: 12px 14px;
        }

        .alert.success {
            background: var(--success-soft);
            color: var(--success);
        }

        .alert.error {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .badge {
            background: var(--surface-muted);
            border-radius: 999px;
            display: inline-flex;
            font-size: 13px;
            font-weight: 700;
            padding: 5px 9px;
        }

        .badge.masuk {
            background: var(--success-soft);
            color: var(--success);
        }

        .badge.keluar {
            background: var(--warning-soft);
            color: #92400e;
        }

        .empty {
            color: var(--muted);
            padding: 20px;
            text-align: center;
        }

        @media (max-width: 720px) {
            .topbar-inner,
            .page-head {
                align-items: stretch;
                flex-direction: column;
            }

            .nav {
                justify-content: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('kategori.index') }}">SIK Transaksi</a>
            <nav class="nav" aria-label="Menu utama">
                <a class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">Kategori</a>
                <a class="{{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">Data Barang</a>
                <a class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">Transaksi</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Periksa kembali input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
