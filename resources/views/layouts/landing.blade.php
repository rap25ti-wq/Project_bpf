
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Sistem Monitoring Kebun Sawit</title>

    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @stack('styles')
</head>

<body>

    @yield('content')

    <script src="{{ asset('template/js/main.js') }}"></script>

    @stack('scripts')

</body>
</html>
