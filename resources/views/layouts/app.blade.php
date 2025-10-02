<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        .bg-primary-custom {
            background-color: #0a0a0a;
        }

        .bg-secondary-custom {
            background-color: #161615;
        }

        .bg-light-custom {
            background-color: #1f1f1d;
        }

        .text-primary-custom {
            color: #B0B0B0;
        }

        .btn-custom {
            background-color: #BCA88D;
        }

        .bg-table-custom {
            background-color: #161615;
            /* contoh warna gelap */
            color: #fff;
            /* teks putih agar kontras */
        }
        .bg-form-custom {
            background-color: #20201f !important; /* Warna dark */
            border: 1px solid #363635;
            color: #e2e8f0;
        }

        .bg-form-custom:focus {
            background-color: #363634 !important;
            border-color: #4e4946;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(225, 161, 66, 0.25);
        }

        .bg-form-custom::placeholder {
            color: #a0aec0;
        }

        /* Untuk select dropdown options */
        .bg-form-custom option {
            background-color: #363634;
            color: #e2e8f0;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-secondary-custom">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="shadow bg-primary-custom ">
                <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>
