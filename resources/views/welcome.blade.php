<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book System - Manajemen Ruang Meeting</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('r.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .hero-bg {
            background-image: url('{{ asset('concing.jpg') }}');
            background-size: cover;
            background-position: center;
            position: absolute;
            inset: 0;
            z-index: -1;
        }
        .hero-overlay {
            background: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(71, 122, 140, 0.9));
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center glass rounded-2xl px-6 py-3 shadow-sm border border-white/50">
            <div class="text-2xl font-extrabold text-[#477a8c] tracking-tight">Book <span class="text-blue-600">System</span></div>
            <a href="/admin/login" class="bg-[#477a8c] text-white px-6 py-2 rounded-xl font-bold hover:bg-[#3a6370] transition-all shadow-lg">Login Admin</a>
        </div>
    </nav>

    <!-- Hero Section with Chongqing Image -->
    <header class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="hero-bg"></div>
        <div class="absolute inset-0 hero-overlay z-0"></div>

        <div class="relative z-10 text-center text-white px-6" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-8 drop-shadow-2xl">
                Solusi Manajemen <br>
                <span class="text-blue-300 underline decoration-blue-500/50">Ruang Meeting Modern</span>
            </h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-100 mb-12 font-medium">
                Platform koordinasi antar departemen terbaik untuk mengelola jadwal meeting di seluruh Plant perusahaan Anda.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="/admin/login" class="bg-white text-[#477a8c] px-12 py-5 rounded-2xl font-black text-xl hover:scale-105 transition-transform shadow-2xl uppercase tracking-widest">Mulai Sekarang</a>
            </div>
        </div>
    </header>

    <!-- Core Features -->
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-sm font-black text-[#477a8c] uppercase tracking-[0.5em] mb-4">Fitur Utama</h2>
                <p class="text-4xl font-extrabold text-gray-900">Efisiensi Koordinasi di Tangan Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="p-10 rounded-[2.5rem] border border-gray-100 bg-gray-50/50 hover:shadow-2xl transition-shadow duration-500" data-aos="fade-right" data-aos-delay="100">
                    <div class="w-16 h-16 bg-blue-100 rounded-3xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H5a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">5 Lokasi Plant</h3>
                    <p class="text-gray-600 leading-relaxed">Cakupan penuh di Surabaya, Krian, Serang, Bogor 1, dan Bogor 2.</p>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-gray-100 bg-gray-50/50 hover:shadow-2xl transition-shadow duration-500" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-[#477a8c]/10 rounded-3xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-[#477a8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0122 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Media Canggih</h3>
                    <p class="text-gray-600 leading-relaxed">Dilengkapi fasilitas Video Conference dan Ruang Training profesional.</p>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-gray-100 bg-gray-50/50 hover:shadow-2xl transition-shadow duration-500" data-aos="fade-left" data-aos-delay="300">
                    <div class="w-16 h-16 bg-amber-100 rounded-3xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Notifikasi Instan</h3>
                    <p class="text-gray-600 leading-relaxed">Undangan otomatis via email dengan detail lengkap dan link Zoom langsung.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section class="py-24 bg-gray-50 relative">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-4xl font-extrabold mb-20 text-center uppercase tracking-widest" data-aos="zoom-in">Alur Kerja Sistem</h2>
            <div class="space-y-16">
                <div class="flex gap-8 items-start" data-aos="fade-right">
                    <span class="flex-shrink-0 w-12 h-12 bg-[#477a8c] text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-xl shadow-[#477a8c]/20">1</span>
                    <div>
                        <h4 class="text-2xl font-bold mb-3 text-gray-900">Pilih Lokasi & Ruangan</h4>
                        <p class="text-gray-600 text-lg">Pilih plant dan ruangan yang tersedia sesuai kebutuhan koordinasi Anda.</p>
                    </div>
                </div>
                <div class="flex gap-8 items-start" data-aos="fade-left">
                    <span class="flex-shrink-0 w-12 h-12 bg-[#477a8c] text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-xl shadow-[#477a8c]/20">2</span>
                    <div>
                        <h4 class="text-2xl font-bold mb-3 text-gray-900">Tentukan Jadwal & Slot</h4>
                        <p class="text-gray-600 text-lg">Sistem pintar kami akan otomatis mengunci slot waktu yang sudah dipesan orang lain.</p>
                    </div>
                </div>
                <div class="flex gap-8 items-start" data-aos="fade-right">
                    <span class="flex-shrink-0 w-12 h-12 bg-[#477a8c] text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-xl shadow-[#477a8c]/20">3</span>
                    <div>
                        <h4 class="text-2xl font-bold mb-3 text-gray-900">Undang Peserta</h4>
                        <p class="text-gray-600 text-lg">Pilih departemen dan user. Mereka akan langsung mendapat email dan notifikasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-sm font-black text-blue-600 uppercase tracking-[0.5em] mb-12" data-aos="fade-up">Project By</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                 <!-- Member 2 -->
                 <div class="group" data-aos="flip-left" data-aos-delay="200">
                    <div class="relative overflow-hidden rounded-[3rem] mb-6 shadow-xl text-left">
                        <img src="{{ asset('person/bernard.jpg') }}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#477a8c]/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-8">
                            <span class="text-white font-bold text-center">Bernard Silaban<br><span class="text-xs font-normal">Product Owner, UI UX Designer</span></span>
                        </div>
                    </div>
                    <h4 class="text-xl font-black text-gray-900">Bernard Silaban</h4>
                    <p class="text-[#477a8c] font-bold mt-1 tracking-widest text-sm">NIM: 411231187</p>
                </div>

 <!-- Member 3 -->
 <div class="group" data-aos="flip-left" data-aos-delay="300">
    <div class="relative overflow-hidden rounded-[3rem] mb-6 shadow-xl text-left">
        <img src="person/riki.jpeg" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-[#477a8c]/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-8">
            <span class="text-white font-bold text-center">Riki<br><span class="text-xs font-normal">Tech Architechture, Documentation</span></span>
        </div>
    </div>
    <h4 class="text-xl font-black text-gray-900">Riki</h4>
    <p class="text-[#477a8c] font-bold mt-1 tracking-widest text-sm">NIM: 411231147</p>
</div>

                <!-- Member 1 -->
                <div class="group" data-aos="flip-left" data-aos-delay="100">
                    <div class="relative overflow-hidden rounded-[3rem] mb-6 shadow-xl text-left">
                        <img src="{{ asset('person/dom.jpg') }}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#477a8c]/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-8">
                            <span class="text-white font-bold text-center">Dominico Salvatore<br><span class="text-xs font-normal">Fullstack Developer</span></span>
                        </div>
                    </div>
                    <h4 class="text-xl font-black text-gray-900">Dominico Salvatore</h4>
                    <p class="text-[#477a8c] font-bold mt-1 tracking-widest text-sm">NIM: 411231094</p>
                </div>
               
               
            </div>
        </div>
    </section>

    <footer class="py-12 text-center text-gray-400 text-sm border-t border-gray-100 bg-white">
        <p class="font-bold mb-2">&copy; {{ date('Y') }} Book System Internal</p>
        <p>Sistem Koordinasi Terpadu Lintas Plant v1.0</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });
    </script>
</body>
</html>
