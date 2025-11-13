@extends('layouts.app')

@section('content')

    {{-- HERO SECTION --}}
    <section id="hero" class="bg-[#0A1A3A] text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20 flex flex-col md:flex-row items-center gap-10">

            <div class="flex-1">
                <p class="text-xs uppercase tracking-[0.2em] text-[#1F6FEB] mb-3">
                    Event Organizer · Jakarta
                </p>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">
                    Event Organizer Baru<br class="hidden sm:block">
                    dengan Visi yang Jelas.
                </h1>
                <p class="mt-5 text-sm sm:text-base text-gray-200 max-w-xl">
                    Infinity Organizer adalah EO baru yang dibentuk pada tahun 2025.
                    Dengan tim muda yang solid, kami membantu brand, perusahaan, dan komunitas
                    menghadirkan event yang rapi, estetik, dan berjalan mulus dari awal hingga akhir.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#events"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-full
                              bg-[#1F6FEB] hover:bg-[#1554b8] text-sm font-semibold">
                        Lihat Rencana Event
                    </a>
                    <a href="#about"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-full
                              border border-white/40 text-sm font-semibold hover:bg-white/10">
                        Tentang Kami
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-3 gap-4 text-xs sm:text-sm text-gray-300">
                    <div>
                        <div class="text-lg sm:text-2xl font-bold text-white">2025</div>
                        Tahun Berdiri
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-bold text-white">Corporate</div>
                        & Exhibition Focus
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-bold text-white">End-to-end</div>
                        Event Management
                    </div>
                </div>
            </div>

            <div class="flex-1 w-full">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-[#071024]">
                    {{-- Banner --}}
                    <div class="h-52 sm:h-64 lg:h-72 flex items-center justify-center">
                        <div class="text-center px-6">
                            <p class="text-xs tracking-[0.3em] uppercase text-[#FACC15] mb-3">
                                Coming Soon · Q4 2025
                            </p>
                            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-wide">
                                INFINITY BUSINESS<br class="hidden sm:block">
                                EXPO & CONFERENCE
                            </h2>
                            <p class="mt-3 text-xs sm:text-sm text-gray-300">
                                Event pameran & konferensi bisnis yang menjadi langkah awal
                                Infinity Organizer memasuki industri MICE.
                            </p>
                        </div>
                    </div>
                    <div class="bg-[#1F2937] px-4 py-3 flex justify-between items-center text-[11px] sm:text-xs text-gray-300">
                        <span>Diselenggarakan oleh Infinity Organizer</span>
                        <span class="hidden sm:inline">#StartWithInfinity</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- RENCANA EVENT --}}
    <section id="events" class="py-14 sm:py-20 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0A1A3A]">
                        Rencana Event Unggulan
                    </h2>
                    <p class="mt-2 text-sm text-gray-600 max-w-md">
                        Sebagai EO baru, Infinity Organizer sedang menyiapkan beberapa
                        konsep event yang siap dikembangkan bersama klien.
                    </p>
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {{-- CARD 1 --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <div class="h-36 bg-[#0A1A3A] flex items-center justify-center text-white text-sm text-center px-4">
                        Launch & Product Experience Day
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="text-sm font-semibold text-[#0A1A3A]">
                            Corporate / Brand Launch Event
                        </h3>
                        <p class="mt-2 text-xs text-gray-500">
                            Untuk peluncuran produk baru, rebranding, atau milestone perusahaan.
                        </p>
                        <p class="mt-3 text-xs text-gray-600 flex-1">
                            Infinity Organizer membantu mengeksekusi acara launching
                            dengan konsep profesional dan visual yang menarik.
                        </p>
                    </div>
                </div>

                {{-- CARD 2 --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <div class="h-36 bg-[#133A7C] flex items-center justify-center text-white text-sm text-center px-4">
                        Exhibition & Mini Expo
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="text-sm font-semibold text-[#0A1A3A]">
                            Business / Community Exhibition
                        </h3>
                        <p class="mt-2 text-xs text-gray-500">
                            Cocok untuk UMKM, komunitas, atau corporate showcase.
                        </p>
                        <p class="mt-3 text-xs text-gray-600 flex-1">
                            Penataan booth, manajemen stand, dan alur pengunjung yang
                            direncanakan dengan baik sehingga acara berjalan lancar.
                        </p>
                    </div>
                </div>

                {{-- CARD 3 --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <div class="h-36 bg-[#1F6FEB] flex items-center justify-center text-white text-sm text-center px-4">
                        Seminar, Conference, & Gathering
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="text-sm font-semibold text-[#0A1A3A]">
                            Business Conference & Corporate Gathering
                        </h3>
                        <p class="mt-2 text-xs text-gray-500">
                            Untuk internal meeting, town hall, atau customer gathering.
                        </p>
                        <p class="mt-3 text-xs text-gray-600 flex-1">
                            Infinity Organizer membantu menyiapkan layout, registrasi,
                            hingga rundown acara agar berjalan profesional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="py-14 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-10 md:grid-cols-2 items-center">

            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0A1A3A]">
                    Tentang Infinity Organizer
                </h2>
                <p class="mt-4 text-sm text-gray-700 leading-relaxed">
                    Infinity Organizer adalah Event Organizer yang berdiri pada tahun 2025,
                    dibentuk dengan visi untuk menghadirkan pengalaman event yang modern,
                    rapi, dan menyenangkan bagi semua pihak.
                </p>
                <p class="mt-4 text-sm text-gray-700 leading-relaxed">
                    Meskipun baru, tim Infinity terdiri dari orang-orang yang sudah
                    pernah menangani berbagai kegiatan — mulai dari komunitas,
                    kampus, hingga corporate event — yang kini bersatu di bawah
                    satu bendera untuk membuat event yang lebih berkualitas.
                </p>
                <p class="mt-4 text-sm text-gray-700 leading-relaxed">
                    Kami percaya bahwa setiap event, sekecil apapun, punya cerita.
                    Tugas kami adalah memastikan cerita itu berjalan dengan baik,
                    dengan persiapan matang dan eksekusi yang profesional.
                </p>
            </div>

            <div class="bg-[#0A1A3A] rounded-2xl text-white p-6 sm:p-8 shadow-xl">
                <h3 class="text-lg font-semibold mb-4">Nilai yang Kami Pegang</h3>
                <ul class="space-y-3 text-sm text-gray-100">
                    <li>• <span class="font-semibold">Responsif:</span> komunikatif dan mudah diajak diskusi.</li>
                    <li>• <span class="font-semibold">Rapi:</span> dokumen, rundown, dan timeline yang jelas.</li>
                    <li>• <span class="font-semibold">Fleksibel:</span> bisa menyesuaikan dengan kebutuhan & budget.</li>
                    <li>• <span class="font-semibold">Estetik:</span> visual yang dipikirkan dengan matang.</li>
                </ul>
                <p class="mt-5 text-xs text-gray-300">
                    Infinity Organizer. Dari langkah kecil menuju event besar Anda berikutnya.
                </p>
            </div>

        </div>
    </section>

@endsection
