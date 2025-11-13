<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infinity Organizer</title>

    {{-- Tailwind via CDN (cukup untuk decoy) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    {{-- NAVBAR NAVY --}}
    <nav class="fixed top-0 inset-x-0 z-50 bg-[#0A1A3A]/95 backdrop-blur shadow">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <a href="#hero" class="flex items-center gap-3">
                    <img src="{{ asset('assets/logo-eo.png') }}"
                        alt="Logo"
                        class="h-8 w-auto sm:h-10">
                    <span class="text-white font-semibold tracking-wide text-sm sm:text-base">
                        Infinity Organizer
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="#hero" class="text-white hover:text-[#1F6FEB]">Home</a>
                    <a href="#events" class="text-white hover:text-[#1F6FEB]">Events</a>
                    <a href="#about" class="text-white hover:text-[#1F6FEB]">About</a>
                    <a href="#contact" class="text-white hover:text-[#1F6FEB]">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <div class="pt-16">
        @yield('content')
    </div>

    {{-- FOOTER NAVY --}}
    <footer class="mt-16 bg-[#0A1A3A] text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 md:grid-cols-3">
            <div>
                <h3 class="text-lg font-semibold">Infinity Organizer</h3>
                <p class="mt-3 text-sm text-gray-300">
                    Your trusted partner for conferences, exhibitions, and corporate events.
                </p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">Quick Links</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-300">
                    <li><a href="#hero" class="hover:text-white">Home</a></li>
                    <li><a href="#events" class="hover:text-white">Our Events</a></li>
                    <li><a href="#about" class="hover:text-white">About Us</a></li>
                </ul>
            </div>
            <div id="contact">
                <h3 class="text-lg font-semibold">Contact</h3>
                <p class="mt-3 text-sm text-gray-300">
                    Jakarta, Indonesia<br>
                    info@Infinityeo.com<br>
                    Instagram: @
                </p>
            </div>
        </div>
        <div class="border-t border-white/10 text-center text-xs text-gray-400 py-4">
            © {{ date('Y') }} Infinity Organizer. All rights reserved.
        </div>
    </footer>

</body>
</html>
