<!DOCTYPE html>
<html>

<head>
    <!-- ... (bagian head tetap) ... -->

    <title>NobleUI - Laravel Admin Dashboard Template</title>

    <!-- color-modes:js -->
    {{-- @vite(['resources/js/pages/color-modes.js']) --}}
    <script>
        // Set theme ke light saja
        document.documentElement.setAttribute('data-bs-theme', 'light');
    </script>

    <!-- Fonts -->
    <!-- ... (bagian fonts tetap) ... -->

    <!-- CSRF Token -->
    <!-- ... (bagian csrf tetap) ... -->

    <!-- Splash Screen -->
    <!-- ... (bagian splash screen tetap) ... -->

    <!-- plugin css -->
    <!-- ... (bagian plugin css tetap) ... -->

    @stack('plugin-styles')

    <!-- CSS for LTR layout-->
    @vite(['resources/sass/app.scss', 'resources/css/custom.css'])

    @stack('style')
</head>

<body data-base-url="{{ url('/') }}">

    <script>
        // Splash screen logic tetap
        var splash = document.createElement("div");
        splash.innerHTML = `
      <div class="splash-screen">
        <div class="logo"></div>
        <div class="spinner"></div>
      </div>`;
        document.body.insertBefore(splash, document.body.firstChild);
        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("loaded");
        });
    </script>
    {{-- Hapus theme switcher logic --}}
    {{-- <script>
        // Theme switcher logic
        document.addEventListener('DOMContentLoaded', function() {
            const switcher = document.getElementById('theme-switcher');
            const theme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)')
                .matches ? 'dark' : 'light');
            switcher.checked = theme === 'dark';

            switcher.addEventListener('change', function() {
                const newTheme = switcher.checked ? 'dark' : 'light';
                document.documentElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
            });
        });
    </script> --}}

    <div class="main-wrapper" id="app">
        <div class="page-wrapper full-page">
            <div class="page-content container-xxl d-flex align-items-center justify-content-center">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- base js -->
    @vite(['resources/js/app.js'])
    <script src="{{ asset('build/plugins/lucide/lucide.min.js') }}"></script>
    <script>
        lucide.createIcons();
    </script>
    <!-- end base js -->

    <!-- plugin js -->
    @stack('plugin-scripts')
    <!-- end plugin js -->

    <!-- common js -->
    @vite(['resources/js/pages/template.js'])
    <!-- end common js -->

    @stack('custom-scripts')
</body>

</html>
