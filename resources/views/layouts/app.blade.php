
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'EduBridge')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="navbar">
        <a href="/" class="logo">Edu<span>Bridge</span></a>

        <nav>
            <a href="/">Home</a>
            <a href="/centres">Find Centres</a>
            <a href="/enrolment">Enrolment</a>
            <a href="/pathways">Pathways</a>
        </nav>

        <select id="language" aria-label="Choose language">
            <option value="en">English</option>
            <option value="ms">Bahasa Melayu</option>
        </select>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <h3>EduBridge</h3>
        <p>Education information for refugee students already residing in Malaysia.</p>
        <p class="footer-note">
            EduBridge does not provide immigration assistance or guarantee admission.
        </p>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
