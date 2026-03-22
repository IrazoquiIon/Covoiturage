<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Covoit Application')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header { background-color: #4CAF93; color: white; text-align: center; padding: 15px; }
        footer { background-color: #4CAF93; color: white; text-align: center; padding: 10px; margin-top: 30px; }
        main { padding: 20px; }
        nav { padding: 8px 20px; font-size: 0.9em; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { background-color: #4CAF93; color: white; border: none; padding: 4px 10px; cursor: pointer; text-decoration: none; border-radius: 3px; }
        .info-box { border: 1px dashed #999; padding: 10px; display: inline-block; margin-bottom: 15px; }
        .info-box table { border: none; }
        .info-box td { border: none; padding: 4px 8px; }
    </style>
</head>
<body>
    @include('partials.header')

    <nav>
        @include('partials.nav')
    </nav>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>