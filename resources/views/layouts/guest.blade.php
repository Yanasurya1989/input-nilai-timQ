<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            overflow: hidden;
            /* ⛔ Hilangkan scroll */
        }

        body {
            background: url("/images/mosque-bg.png") no-repeat center center fixed;
            background-size: cover;

            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* 🔲 Overlay biar lebih fokus */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            /* efek gelap */
            z-index: 0;
        }

        body::before {
            background: rgba(0, 0, 0, 0.3);
            /* agak terang, jangan full abu */
        }


        /* 🎴 Card login/register */
        .auth-card {
            position: relative;
            z-index: 1;
            border-radius: 15px;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        @yield('content')
    </div>
</body>

</html>
