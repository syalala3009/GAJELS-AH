<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tim Pengembang - SMK Tunas Media</title>
    <link rel="icon" href="{{ asset('logo/logoTM.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* ── Fade-up reveal (scroll-triggered via JS) ── */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stagger delays for grid cards */
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.25s; }
        .reveal-delay-3 { transition-delay: 0.4s; }

        /* ── Hero text animation ── */
        .hero-title {
            opacity: 0;
            transform: translateY(30px);
            animation: heroFadeUp 0.9s ease 0.2s forwards;
        }
        .hero-sub {
            opacity: 0;
            transform: translateY(20px);
            animation: heroFadeUp 0.9s ease 0.5s forwards;
        }
        @keyframes heroFadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Animated gradient hero background ── */
        .hero-bg {
            background: linear-gradient(135deg, #e5e7eb, #d1d5db, #e5e7eb, #f3f4f6);
            background-size: 300% 300%;
            animation: gradientShift 8s ease infinite;
        }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ── Lead image: subtle float ── */
        .float-image {
            animation: floatY 5s ease-in-out infinite;
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-10px); }
        }

        .float-slow {
            animation: floatY 6s ease-in-out infinite;
        }

        .float-slower {
            animation: floatY 8s ease-in-out infinite;
        }

        .thanks-name {
            font-family: Georgia, 'Times New Roman', serif;
            font-style: italic;
            letter-spacing: 0.01em;
            color: transparent;
            -webkit-text-stroke: 1px #111827;
            text-stroke: 1px #111827;
        }

        /* ── Card hover: lift + glow ── */
        .team-card {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .team-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        }

        /* ── Card image zoom on hover ── */
        .team-card img {
            transition: transform 0.6s ease;
        }
        .team-card:hover img {
            transform: scale(1.08);
        }

        /* ── Card overlay slide-up ── */
        .card-overlay-info {
            transform: translateY(10px);
            opacity: 0.85;
            transition: transform 0.4s ease, opacity 0.4s ease;
        }
        .team-card:hover .card-overlay-info {
            transform: translateY(0px);
            opacity: 1;
        }

        /* ── Shimmer on role label ── */
        .role-label {
            position: relative;
            overflow: hidden;
        }
        .role-label::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shimmer 3s ease infinite;
        }
        @keyframes shimmer {
            0%   { left: -100%; }
            60%  { left: 150%; }
            100% { left: 150%; }
        }

        /* ── Lead section: slide-in from sides ── */
        .slide-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .slide-right {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            transition-delay: 0.15s;
        }
        .slide-left.visible,
        .slide-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* ── Divider line animate ── */
        .divider-line {
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #6b7280, transparent);
            transition: width 1s ease;
        }
        .divider-line.visible {
            width: 80px;
        }

        /* ── Subtle pulse on lead badge ── */
        .lead-badge {
            animation: pulseBadge 3s ease-in-out infinite;
        }
        @keyframes pulseBadge {
            0%, 100% { opacity: 0.8; }
            50%       { opacity: 1; }
        }
    </style>
</head>
<body class="antialiased bg-white">

    <!-- Navbar -->
    <x-navbar-component />

    <!-- Hero Section -->
    <section class="hero-bg py-20 px-4 md:px-8">
        <div class="max-w-6xl mx-auto text-center">
            <h1 class="hero-title text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Tim Pengembang
            </h1>
            <p class="hero-sub text-lg text-gray-600 max-w-2xl mx-auto">
                Kenali tim yang <span class="text-purple-500">bekerja keras</span> mengembangkan sistem Seleksi Bakat &amp; Minat
                SMK Tunas Media
            </p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-24 bg-gray-100 px-6">

        <!-- Lead Project -->
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center mb-20">

            <!-- Image -->
            <div class="slide-left relative w-full max-w-md mx-auto">
                <div class="float-image relative rounded-3xl overflow-hidden shadow-2xl bg-gray-100">
                    <img src="{{ asset('assets/wakasek_kurikulum.jpg') }}"
                         class="w-full h-auto object-contain">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent pointer-events-none"></div>

                    <div class="card-overlay-info absolute bottom-6 left-6 text-white">
                        <p class="role-label lead-badge text-xs tracking-widest uppercase opacity-80">
                            Lead of Project
                        </p>
                        <h3 class="text-2xl font-semibold">
                            Wakil Kepala Sekolah
                        </h3>
                        <div class="divider-line mt-2"></div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="slide-right text-gray-600 leading-relaxed space-y-6">
                <p>
                    Memilih sekolah yang tepat adalah langkah awal yang sangat penting bagi masa depan anak.
                    Di SMK Tunas Media, pembelajaran dirancang agar peserta didik tidak hanya lulus,
                    tetapi memiliki keahlian nyata yang relevan dengan dunia kerja.
                </p>
                <p>
                    Metode pembelajaran menekankan praktik, diskusi, dan pemecahan masalah nyata
                    agar siswa terlatih dalam menghadapi tantangan industri.
                </p>
            </div>

        </div>

        <!-- Team Grid -->
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-10">

            <!-- Card 1 -->
           <div class="team-card reveal reveal-delay-1 relative rounded-3xl overflow-hidden shadow-xl cursor-pointer" onclick="window.open('https://tegardevsaja.github.io/prtflio-tgr/', '_blank')">
                <img src="{{ asset('assets/tegar.png') }}"
                     class="w-full h-[420px] object-cover object-top scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                <div class="card-overlay-info absolute bottom-6 left-6 text-white">
                    <p class="role-label text-xs tracking-widest uppercase opacity-80">
                        Master Project
                    </p>
                    <h3 class="text-xl font-semibold">
                        Tegar Kurniawan
                    </h3>
                    <div class="divider-line mt-2"></div>
                    <!-- Social Media -->
                    <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1">
                           <a href="https://instagram.com/tegardevstudio"
   onclick="event.stopPropagation()"
   target="_blank"
   class="text-xs text-white/80 hover:text-pink-400 transition-colors flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                @tegardevstudio
                            </a>
                       <a href="https://instagram.com/tegardevsaja"
   onclick="event.stopPropagation()"
   target="_blank"
   class="text-xs text-white/80 hover:text-pink-400 transition-colors flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            @tegardevsaja
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="team-card reveal reveal-delay-2 relative rounded-3xl overflow-hidden shadow-xl">
                <img src="{{ asset('assets/kayra.png') }}"
                     class="w-full h-[420px] object-cover">

                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                <div class="card-overlay-info absolute bottom-6 left-6 text-white">
                    <p class="role-label text-xs tracking-widest uppercase opacity-80">
                        System Analyst
                    </p>
                    <h3 class="text-xl font-semibold">
                        Kayra Sahadewa
                    </h3>
                    <div class="divider-line mt-2"></div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="team-card reveal reveal-delay-3 relative rounded-3xl overflow-hidden shadow-xl">
                <img src="{{ asset('assets/Aisyah.png') }}"
                     class="w-full h-[420px] object-cover">

                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                <div class="card-overlay-info absolute bottom-6 left-6 text-white">
                    <p class="role-label text-xs tracking-widest uppercase opacity-80">
                        Asset Support Management
                    </p>
                    <h3 class="text-xl font-semibold">
                        Aisyah Nuzulul Rizky
                    </h3>
                    <div class="divider-line mt-2"></div>
                    <!-- Social Media -->
                    <div class="mt-3">
                        <a href="https://instagram.com/anrcreative" target="_blank" rel="noopener" class="text-xs text-white/80 hover:text-pink-400 transition-colors flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            @anrcreative
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

<section class=" py-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        
        <div class="relative bg-black text-white rounded-3xl overflow-hidden px-8 py-20 border border-white/10">

            <!-- RIGHT DECORATION -->
            <div class="absolute right-0 top-0 w-[400px] h-full pointer-events-none">
                <div class="absolute top-[-50px] right-[-50px] w-[300px] h-[300px] bg-purple-600 opacity-20 blur-3xl rounded-full"></div>
                <div class="absolute bottom-[-50px] right-[50px] w-[200px] h-[200px] bg-indigo-500 opacity-10 blur-2xl rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-10 items-center">

                <!-- LEFT -->
                <div class="relative max-w-sm mx-auto md:max-w-none">
                    <div class="bg-zinc-900 rounded-2xl p-4 shadow-xl border border-white/10">
                       <img 
    id="tiltImage"
    src="/logo/tds.png" 
    class="rounded-xl w-full h-[220px] object-cover transition-transform duration-200"
/>
                    </div>
                </div>

                <!-- CENTER -->
                <div class="text-left">
                    <p class="text-sm tracking-widest text-gray-400 mb-4">
                        SUPPORT BY TEGAR STUDIO
                    </p>

                    <h2 class="text-3xl md:text-5xl font-bold leading-tight mb-6">
                        Building Digital <br>
                        Products That <br>
                        Actually Work
                    </h2>

                    <p class="text-gray-400 mb-8 max-w-md">
                        Tegar Studio berfokus pada pembuatan website modern,
                        UI/UX yang clean, dan solusi digital yang siap dipakai di dunia nyata.
                    </p>

                    <div class="flex flex-wrap gap-4 justify-start">
                        <a href="https://tegardevsaja.github.io/TegarStudios/" target="_blank" rel="noopener" class="bg-white text-black px-6 py-3 rounded-full">
                            Explore →
                        </a>
                        <a href="https://instagram.com/tegardevstudio" target="_blank" rel="noopener" class="border border-white/30 px-6 py-3 rounded-full">
                            Instagram
                        </a>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="flex justify-center items-center relative min-h-[280px] md:min-h-[320px] max-w-sm mx-auto w-full md:max-w-none">
                    <div class="relative z-10 w-full max-w-[260px] rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-md p-5 shadow-2xl">
                        <div class="flex items-center justify-between mb-5">
                            <span class="text-[11px] tracking-[0.3em] text-gray-400">DIGITAL STACK</span>
                            <span class="w-3 h-3 rounded-full bg-emerald-400 shadow-[0_0_18px_rgba(74,222,128,0.8)]"></span>
                        </div>

                        <div class="space-y-3">
                            <div class="rounded-2xl border border-white/10 bg-black/30 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-300">Web Design</span>
                                    <span class="text-xs text-purple-300">UI/UX</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full w-[88%] rounded-full bg-gradient-to-r from-purple-400 to-fuchsia-500"></div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-black/30 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-300">Development</span>
                                    <span class="text-xs text-sky-300">Launch Ready</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full w-[92%] rounded-full bg-gradient-to-r from-sky-400 to-cyan-400"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="text-[11px] uppercase tracking-[0.25em] text-gray-500 mb-2">Focus</div>
                                <div class="text-sm md:text-lg font-semibold text-white">Clean Interface</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="text-[11px] uppercase tracking-[0.25em] text-gray-500 mb-2">Result</div>
                                <div class="text-sm md:text-lg font-semibold text-white">Real Use Case</div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<section class="py-16 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="relative overflow-hidden rounded-[2rem] border border-gray-200 bg-gradient-to-br from-white via-gray-50 to-purple-50 px-8 py-16 md:px-12">
            <div class="absolute -top-20 right-0 h-56 w-56 rounded-full bg-purple-200/50 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 h-48 w-48 rounded-full bg-sky-200/40 blur-3xl pointer-events-none"></div>

            <div class="relative grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-center">
                <div>
                    <p class="mb-4 text-sm font-semibold tracking-[0.35em] text-purple-600">
                        SPECIAL THANKS
                    </p>

                    <h2 class="text-3xl md:text-5xl font-bold leading-tight text-gray-900 mb-6">
                        Terima kasih untuk
                        <span class="thanks-name text-gray-900">Kayra</span>
                        dan
                        <span class="thanks-name text-gray-900">Aisyah</span>
                    </h2>

                    <p class="max-w-2xl text-base md:text-lg leading-relaxed text-gray-600">
                        Apresiasi khusus untuk Kayra dan Aisyah atas dukungan, waktu, dan energi
                        yang ikut menguatkan proses pengerjaan halaman ini. Kehadiran mereka ikut
                        memberi warna pada perjalanan pengembangan yang kami bangun.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-[1.75rem] border border-white/70 bg-white/80 p-6 shadow-[0_20px_60px_rgba(124,58,237,0.08)] backdrop-blur">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="text-xs font-semibold tracking-[0.25em] text-purple-500">KAYRA</span>
                            <span class="h-3 w-3 rounded-full bg-purple-500"></span>
                        </div>
                        <div class="text-2xl font-bold text-gray-900 mb-2">System Analyst</div>
                        <p class="text-sm leading-relaxed text-gray-600">
                            Berkontribusi dalam analisis alur sistem, penyusunan kebutuhan, dan arah logika agar proses pengembangan tetap terstruktur.
                        </p>
                    </div>

                    <div class="rounded-[1.75rem] border border-white/70 bg-white/80 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.12)] backdrop-blur">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="text-xs font-semibold tracking-[0.25em] text-sky-300">AISYAH</span>
                            <span class="h-3 w-3 rounded-full bg-sky-400"></span>
                        </div>
                        <div class="text-2xl font-bold text-gray-900 mb-2">Asset Support Management</div>
                        <p class="text-sm leading-relaxed text-gray-600">
                            Mendukung pengelolaan aset pendukung proyek agar kebutuhan visual dan materi penunjang tetap siap digunakan dengan baik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Footer -->
    <x-footer-component />
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ========================
    // SCROLL ANIMATION
    // ========================
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');

                const line = entry.target.querySelector('.divider-line');
                if (line) line.classList.add('visible');

                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal, .slide-left, .slide-right').forEach(el => {
        observer.observe(el);
    });

    document.querySelectorAll('.divider-line').forEach(el => {
        observer.observe(el);
    });


    // ========================
    // TILT IMAGE (FIXED)
    // ========================
    const img = document.getElementById('tiltImage');
    if (!img) return;

    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;

    document.addEventListener('mousemove', (e) => {
        const { innerWidth, innerHeight } = window;

        targetX = (e.clientX / innerWidth - 0.5) * 2;
        targetY = (e.clientY / innerHeight - 0.5) * 2;
    });

    function animate() {
        currentX += (targetX - currentX) * 0.2;
        currentY += (targetY - currentY) * 0.2;

        const rotateY = Math.max(-12, Math.min(12, currentX * 12));
        const rotateX = Math.max(-8, Math.min(8, -currentY * 8));

        img.style.transform = `
            perspective(700px)
            rotateX(${rotateX}deg)
            rotateY(${rotateY}deg)
            scale(1.04)
        `;

        requestAnimationFrame(animate);
    }

    animate();
});
</script>
</body>
</html>
