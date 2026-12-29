@php
    $isEs = app()->getLocale() === 'es';
    $title = $isEs ? 'página no encontrada.' : 'page not found.';
    $subtitle = $isEs
        ? 'La ruta solicitada no existe, fue movida o la encuesta ya expiró.'
        : 'The requested page does not exist, was moved, or the survey has expired.';
    $btn = $isEs ? 'VOLVER AL INICIO' : 'BACK TO HOME';
    $redirectText = $isEs ? 'Redirigiendo en' : 'Redirecting in';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="6;url={{ url('/') }}">
    <title>404 — SystemForms</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #E6E6E6;
            color: #111111;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 32px;
        }
        header, footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #4A4A4A;
        }
        header a { color: #111111; text-decoration: none; }
        main {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: center;
            margin: 40px 0;
        }
        @media (min-width: 768px) {
            main { grid-template-columns: 1fr 1.2fr; }
        }
        .code {
            font-size: clamp(96px, 18vw, 220px);
            font-weight: 900;
            line-height: 0.85;
            letter-spacing: -0.05em;
            color: #111111;
        }
        .panel {
            background: #FA4A28;
            border-radius: 6px;
            padding: 40px;
            color: #111111;
        }
        .panel h1 {
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 700;
            letter-spacing: -0.02em;
            text-transform: lowercase;
            margin-bottom: 12px;
        }
        .panel p {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            line-height: 1.6;
            max-width: 420px;
            margin-bottom: 28px;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }
        .cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #111111;
            color: #FA4A28;
            text-decoration: none;
            padding: 14px 24px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            border-radius: 4px;
        }
        .cta:hover { background: #000000; }
        .timer {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ url('/') }}">+1 &nbsp; SYSTEMFORMS</a>
        <span>ERROR 404</span>
    </header>

    <main>
        <div class="code">404</div>
        <div class="panel">
            <h1>{{ $title }}</h1>
            <p>{{ $subtitle }}</p>
            <div class="actions">
                <a href="{{ url('/') }}" class="cta">
                    <span>{{ $btn }}</span>
                    <span>→</span>
                </a>
                <span class="timer">{{ $redirectText }} <strong id="sec">6</strong>s</span>
            </div>
        </div>
    </main>

    <footer>
        <span>SYSTEMFORMS · DAVID AGUDELO VALENCIA</span>
        <span>•••</span>
    </footer>

    <script>
        let s = 6;
        const el = document.getElementById('sec');
        setInterval(() => {
            s = Math.max(0, s - 1);
            if (el) el.textContent = s;
        }, 1000);
    </script>
</body>
</html>
