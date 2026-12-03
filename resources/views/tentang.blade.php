<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — Daryani Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F7F5EE',
                        sage: '#ECEBE1',
                        forest: '#1E392A',
                        'forest-dark': '#162B1F',
                        olive: '#5C655D',
                        leaf: '#82C341',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-forest font-sans antialiased selection:bg-forest selection:text-cream">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-cream/95 backdrop-blur-sm border-b border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between gap-6">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-forest shrink-0">
                Daryani Store
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-olive">
                <a href="{{ url('/') }}" class="hover:text-forest transition-colors">Beranda</a>
                <a href="{{ url('/tentang') }}" class="text-forest font-semibold underline underline-offset-8 decoration-forest/70 decoration-2">Tentang</a>
                <a href="{{ url('/produk') }}" class="hover:text-forest transition-colors">Produk</a>
                <a href="{{ url('/kontak') }}" class="hover:text-forest transition-colors">Kontak</a>
            </nav>

            <!-- Search Bar -->
            <div class="hidden sm:flex items-center bg-sage rounded-full px-4 py-2 w-56 lg:w-64 border border-forest/10 focus-within:border-forest/30 transition-colors">
                <svg class="w-4 h-4 text-olive shrink-0 mr-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                </svg>
                <input
                    type="text"
                    placeholder="Cari produk..."
                    aria-label="Cari produk"
                    class="bg-transparent text-xs text-forest placeholder:text-olive/70 focus:outline-none w-full"
                >
            </div>
        </div>
    </header>

    <!-- Header / Hero Section -->
    <section class="pt-14 pb-12 lg:pt-20 lg:pb-16">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-4">
                <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-olive">
                    TENTANG KAMI
                </p>
                <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-tight tracking-tight text-forest">
                    Kenali Daryani Store
                </h1>
                <p class="text-sm sm:text-[15px] leading-relaxed text-olive">
                    Dari Sokaraja, kami menyediakan produk herbal, media tanam, dan perlengkapan rumah tangga untuk kebutuhan sehari-hari.
                </p>
            </div>

            <!-- Wide Banner Image -->
            <div class="rounded-2xl overflow-hidden shadow-md aspect-[16/7] bg-sage">
                <img
                    src="https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=1600&q=80"
                    alt="Suasana Daryani Store Sokaraja"
                    class="w-full h-full object-cover"
                >
            </div>
        </div>
    </section>

    <!-- Profil Toko Section -->
    <section class="py-14 lg:py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <!-- Left Image -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl overflow-hidden shadow-sm aspect-[4/3.2] bg-sage">
                        <img
                            src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1000&q=80"
                            alt="Profil Toko Daryani Store"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>

                <!-- Right Content -->
                <div class="lg:col-span-6 space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-px bg-olive/50"></span>
                        <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                            PROFIL TOKO
                        </p>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                        Solusi Lengkap untuk Rumah Sehat dan Asri
                    </h2>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive">
                        Daryani Store menghadirkan lini produk Organic &amp; Healthy untuk mendukung gaya hidup sehat keluarga Anda. Kami menyediakan ragam obat herbal alami, media tanam berkualitas untuk pekarangan hijau, serta kebutuhan harian rumah tangga terlengkap dengan harga terjangkau dan pelayanan terpercaya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Official Partner Strip -->
    <section class="bg-sage py-6 border-y border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 flex items-center justify-center gap-5">
            <span class="text-[11px] font-semibold tracking-[0.22em] uppercase text-olive">
                OFFICIAL PARTNER PRODUCT
            </span>
            <span class="h-5 w-px bg-forest/15"></span>
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-leaf/20 flex items-center justify-center text-leaf">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                    </svg>
                </span>
                <span class="w-8 h-8 rounded-full bg-leaf/20 flex items-center justify-center text-leaf">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </span>
            </div>
        </div>
    </section>

    <!-- Pilihan Produk Section (Dark Forest Green) -->
    <section class="bg-forest text-cream py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Header -->
            <div class="space-y-3 max-w-xl">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-px bg-cream/40"></span>
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-cream/70">
                        PILIHAN PRODUK
                    </p>
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-cream">
                    Yang tersedia di toko kami
                </h2>
                <p class="text-sm text-cream/75">
                    Tiga kategori untuk merawat diri, tanaman, dan rumah.
                </p>
            </div>

            <!-- 3 Category Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- Card 1: Herbal alami -->
                <div class="space-y-4 group">
                    <div class="rounded-2xl overflow-hidden bg-forest-dark aspect-[4/3]">
                        <img
                            src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=900&q=80"
                            alt="Herbal alami"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="font-serif text-xl font-bold text-cream">Herbal alami</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                            Pilihan produk herbal untuk melengkapi rutinitas sehari-hari.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Media tanam -->
                <div class="space-y-4 group">
                    <div class="rounded-2xl overflow-hidden bg-forest-dark aspect-[4/3]">
                        <img
                            src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=900&q=80"
                            alt="Media tanam"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="font-serif text-xl font-bold text-cream">Media tanam</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                            Media tanam untuk merawat tanaman pot dan pekarangan.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Perlengkapan rumah tangga -->
                <div class="space-y-4 group">
                    <div class="rounded-2xl overflow-hidden bg-forest-dark aspect-[4/3]">
                        <img
                            src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=900&q=80"
                            alt="Perlengkapan rumah tangga"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="font-serif text-xl font-bold text-cream">Perlengkapan rumah tangga</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                            Perlengkapan untuk berbagai kebutuhan rumah tangga sehari-hari.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Kami Section -->
    <section class="py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-px bg-olive/50"></span>
                        <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                            KONTAK KAMI
                        </p>
                    </div>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                        Temukan kami<br> di Sokaraja
                    </h2>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive max-w-sm">
                        Hubungi kami melalui WhatsApp jika Anda ingin bertanya tentang produk atau ketersediaannya.
                    </p>
                </div>

                <!-- Right Contact Cards -->
                <div class="lg:col-span-7 space-y-4">
                    <!-- Alamat -->
                    <div class="flex items-start gap-4 p-5 rounded-xl bg-sage">
                        <div class="w-10 h-10 rounded-full bg-forest text-cream flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="text-xs sm:text-sm leading-relaxed">
                            <p class="font-semibold text-forest">Alamat</p>
                            <p class="text-olive">Jalan S. Parman</p>
                            <p class="text-olive">Kalikidang, Kec. Sokaraja,</p>
                            <p class="text-olive">Kabupaten Banyumas, Jawa Tengah 53181</p>
                        </div>
                    </div>

                    <!-- No. WhatsApp -->
                    <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="flex items-center gap-4 p-5 rounded-xl bg-sage hover:bg-sage/80 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-forest text-cream flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="text-xs sm:text-sm leading-relaxed">
                            <p class="font-semibold text-forest">No. WhatsApp</p>
                            <p class="text-olive">0858-0355-3515</p>
                        </div>
                    </a>

                    <!-- Jam Operasional -->
                    <div class="flex items-center gap-4 p-5 rounded-xl bg-sage">
                        <div class="w-10 h-10 rounded-full bg-forest text-cream flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-xs sm:text-sm leading-relaxed">
                            <p class="font-semibold text-forest">Jam Operasional</p>
                            <p class="text-olive">Senin – Minggu</p>
                            <p class="text-olive">08.00 – 20.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-forest text-cream pt-16 pb-10">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-cream/10">
                <!-- Brand -->
                <div class="md:col-span-5 space-y-3">
                    <h3 class="font-serif text-2xl font-bold text-cream">Daryani Store</h3>
                    <p class="text-xs text-cream/70">Solusi rumah sehat dan asri.</p>
                </div>

                <!-- Jelajahi -->
                <div class="md:col-span-3 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/50">JELAJAHI</p>
                    <ul class="space-y-2 text-xs text-cream/80">
                        <li><a href="{{ url('/') }}" class="hover:text-cream transition-colors">Beranda</a></li>
                        <li><a href="{{ url('/tentang') }}" class="hover:text-cream transition-colors">Tentang</a></li>
                        <li><a href="{{ url('/produk') }}" class="hover:text-cream transition-colors">Produk</a></li>
                        <li><a href="{{ url('/kontak') }}" class="hover:text-cream transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <!-- Kontak Kami -->
                <div class="md:col-span-4 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/50">KONTAK KAMI</p>
                    <div class="space-y-2 text-xs text-cream/80 leading-relaxed">
                        <p>0858-0355-3515</p>
                        <p>Senin – Minggu • 08.00 – 20.00 WIB</p>
                        <p>Jalan S. Parman, Kalikidang, Kec. Sokaraja, Kabupaten Banyumas, Jawa Tengah 53181</p>
                    </div>
                </div>
            </div>

            <div class="pt-8 text-[11px] text-cream/50">
                &copy; {{ date('Y') }} Daryani Store
            </div>
        </div>
    </footer>

</body>
</html>
