<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LABORA - Laboratory Resource Management')</title>
    <meta name="description" content="@yield('description', 'Temukan alat, reservasi ruang, dan kelola peminjaman laboratorium dalam satu tempat.')">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font hanya berlaku di halaman landing, tidak mengubah layout lain --}}
    <style>
        .landing-root { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .landing-root details > summary { list-style: none; }
        .landing-root details > summary::-webkit-details-marker { display: none; }
        .landing-root details[open] .faq-plus { display: none; }
        .landing-root details:not([open]) .faq-minus { display: none; }
    </style>
</head>
<body class="landing-root bg-white text-[#111c33] antialiased">
    @yield('content')
</body>
</html>