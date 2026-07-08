<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ERP Online Achat') }}</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <style>
            body { font-family: 'Inter', sans-serif; }
            .font-display { font-family: 'Oswald', sans-serif; }
            .stamp {
                border: 2px dashed #ffffff;
                border-radius: 50%;
                transform: rotate(-6deg);
            }
        </style>
    </head>
    <body class="bg-red-700 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">

            <div class="text-center mb-6">
                <div class="stamp w-14 h-14 flex items-center justify-center mx-auto mb-3">
                    <span class="font-display text-[9px] font-bold text-white text-center leading-tight">
                        ONLINE<br>ACHAT
                    </span>
                </div>
                <p class="text-[13px] text-red-100">Bon retour parmi nous</p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-7 bg-white rounded-lg">
                {{ $slot }}
            </div>

        </div>
    </body>
</html>