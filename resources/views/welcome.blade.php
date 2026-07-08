<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ERP Online Achat') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Oswald', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        .stamp {
            border: 2px dashed #ffffff;
            border-radius: 50%;
            transform: rotate(-8deg);
        }

        .route-line {
            position: relative;
            height: 2px;
            background-image: repeating-linear-gradient(to right, #ffffff 0, #ffffff 6px, transparent 6px, transparent 12px);
        }

        .route-dot {
            position: absolute;
            top: 50%;
            width: 10px;
            height: 10px;
            background: #ffffff;
            border-radius: 50%;
            transform: translateY(-50%);
            animation: voyage 4s linear infinite;
        }

        @keyframes voyage {
            0%   { left: 0%; }
            100% { left: 96%; }
        }

        @media (prefers-reduced-motion: reduce) {
            .route-dot { animation: none; left: 50%; }
        }
    </style>
</head>
<body class="bg-red-700 text-white antialiased">

    <div class="min-h-screen flex flex-col">

        <div class="flex-1 flex items-center justify-center px-6 py-16">
            <div class="max-w-2xl w-full">

                <div class="flex items-center justify-between mb-10">
                    <p class="font-mono text-[12px] uppercase tracking-widest text-red-100">
                        ERP de Gestion Online-Achat
                    </p>
                    <div class="stamp w-20 h-20 flex items-center justify-center shrink-0">
                        <span class="font-display text-[11px] font-bold text-white text-center leading-tight">
                            ONLINE<br>ACHAT
                        </span>
                    </div>
                </div>

                <h1 class="font-display text-[40px] sm:text-[52px] font-bold leading-[1.05] text-white mb-4">
                    Chine <span class="text-gray-900">&rarr;</span> Burkina Faso
                </h1>

                <p class="text-[16px] text-red-50 mb-10 max-w-lg">
                    Le systeme de gestion interne d'Online Achat : suivi des clients, des commandes
                    importees de Chine et de leur acheminement jusqu'au Burkina Faso.
                </p>

                <div class="mb-10">
                    <div class="flex items-center justify-between font-mono text-[12px] text-red-100 mb-2">
                        <span>ORIGINE — CN</span>
                        <span>DESTINATION — BF</span>
                    </div>
                    <div class="route-line">
                        <div class="route-dot"></div>
                    </div>
                </div>

                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-gray-900 text-white text-[14px] font-medium rounded-sm hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-700">
                        Acceder au tableau de bord
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-gray-900 text-white text-[14px] font-medium rounded-sm hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-700">
                        Se connecter
                    </a>
                @endauth

            </div>
        </div>

        <p class="text-center text-[14px] text-white py-4 border-t border-red-600">
            &copy; {{ date('Y') }} Online Achat. Tous droits reserves.
        </p>

    </div>

</body>
</html>