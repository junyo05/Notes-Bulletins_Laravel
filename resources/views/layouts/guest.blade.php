<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPortal — @yield('title', 'University Management System')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1a2744;
            --navy-mid: #243352;
            --blue: #2d4a8a;
            --blue-light: #3d6dd4;
            --accent: #4f8ef7;
            --bg: #f0f2f7;
            --white: #ffffff;
            --text: #1a2744;
            --text-muted: #6b7a99;
            --border: #dde3f0;
            --shadow: 0 4px 24px rgba(26,39,68,0.10);
            --radius: 14px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
</body>
</html>
