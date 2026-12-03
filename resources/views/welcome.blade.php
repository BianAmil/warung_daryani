<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daryani Store — Organic &amp; Healthy</title>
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
            <a href="#beranda" class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-forest shrink-0">
                Daryani Store
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-olive">
                <a href="#beranda" class="text-forest font-semibold underline underline-offset-8 decoration-forest/70 decoration-2">Beranda</a>
                <a href="{{ url('/tentang') }}" class="hover:text-forest transition-colors">Tentang</a>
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

    <!-- Hero Section -->
    <section id="beranda" class="py-14 lg:py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-6 space-y-6">
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                        ORGANIC &amp; HEALTHY
                    </p>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[52px] font-bold leading-[1.12] tracking-tight text-forest">
                        Lengkapi Rumah Anda dengan Kebaikan Alami Setiap Hari
                    </h1>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive max-w-lg">
                        Hadirkan keseimbangan alami di dalam rumah Anda. Kami menyediakan obat herbal pilihan yang aman untuk kesehatan tubuh, media bercocok tanam yang menyegarkan suasana, serta perlengkapan rumah tangga terlengkap untuk memenuhi segala kebutuhan harian keluarga.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="#produk" class="inline-flex items-center justify-center px-7 py-3 rounded-full bg-forest text-cream text-xs font-semibold tracking-wide hover:bg-forest-dark transition-colors shadow-sm">
                            Shop Now
                        </a>
                        <a href="#kontak" class="inline-flex items-center justify-center px-7 py-3 rounded-full border border-forest/30 text-forest text-xs font-semibold tracking-wide hover:bg-sage transition-colors">
                            Contact Us
                        </a>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl overflow-hidden shadow-md aspect-[4/3.6] bg-sage">
                        <img
                            src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1000&q=80"
                            alt="Produk Herbal dan Tanaman Alami Daryani Store"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eco-Friendly Strip -->
    <section class="bg-sage py-6 border-y border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 flex items-center justify-center gap-5">
            <span class="text-[11px] font-semibold tracking-[0.22em] uppercase text-olive">
                OFFICIAL ECO-FRIENDLY PRODUCT
            </span>
            <span class="h-5 w-px bg-forest/15"></span>
            <div class="flex items-center gap-2.5">
                <!-- Leaf Badge 1 -->
                <span class="w-8 h-8 rounded-full bg-leaf/20 flex items-center justify-center text-leaf">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                    </svg>
                </span>
                <!-- Leaf Badge 2 -->
                <span class="w-8 h-8 rounded-full bg-leaf/20 flex items-center justify-center text-leaf">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </span>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <section id="tentang" class="py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Header Row -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-6 space-y-3">
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                        TENTANG KAMI
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                        Solusi Lengkap untuk<br class="hidden sm:inline"> Rumah Sehat dan Asri
                    </h2>
                </div>
                <div class="lg:col-span-6 lg:pt-6">
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive">
                        Daryani Store menghadirkan lini produk Organic &amp; Healthy untuk mendukung gaya hidup sehat keluarga Anda. Kami menyediakan ragam obat herbal alami, media tanam berkualitas untuk pekarangan hijau, serta kebutuhan harian rumah tangga terlengkap dengan harga terjangkau dan pelayanan terpercaya.
                    </p>
                </div>
            </div>

            <!-- 2-Column Photos -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl overflow-hidden shadow-sm aspect-[4/3] bg-sage">
                    <img
                        src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1000&q=80"
                        alt="Obat Herbal Alami"
                        class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                    >
                </div>
                <div class="rounded-2xl overflow-hidden shadow-sm aspect-[4/3] bg-sage">
                    <img
                        src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1000&q=80"
                        alt="Media Tanam dan Tanaman Herbal"
                        class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Our Product Section (Dark Forest Green) -->
    <section id="produk" class="bg-forest text-cream py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Header Row -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-3 max-w-xl">
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-cream/70">
                        OUR PRODUCT
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-cream">
                        Pilihan Terbaik untuk<br class="hidden sm:inline"> Kesehatan dan Hunian Anda
                    </h2>
                </div>
                <div>
                    <a href="#kontak" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-cream text-forest text-xs font-semibold hover:bg-sage transition-colors">
                        <span>Temukan produk kami lainnya</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Bento 3-Column Photo Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                <!-- Left Tall Card -->
                <div class="md:col-span-5 rounded-2xl overflow-hidden bg-forest-dark aspect-[4/5] md:aspect-auto md:h-[460px]">
                    <img
                        src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=1000&q=80"
                        alt="Botol Apotek Herbal dan Rempah"
                        class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                    >
                </div>

                <!-- Middle Stacked 2 Cards -->
                <div class="md:col-span-3 flex flex-col gap-5 md:h-[460px]">
                    <div class="rounded-2xl overflow-hidden bg-forest-dark flex-1">
                        <img
                            src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=800&q=80"
                            alt="Tanaman Hias Daun Tropis"
                            class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                        >
                    </div>
                    <div class="rounded-2xl overflow-hidden bg-forest-dark flex-1">
                        <img
                            src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=800&q=80"
                            alt="Media Tanam Organik dan Pot Terakota"
                            class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                        >
                    </div>
                </div>

                <!-- Right Tall Card -->
                <div class="md:col-span-4 rounded-2xl overflow-hidden bg-forest-dark aspect-[4/5] md:aspect-auto md:h-[460px]">
                    <img
                        src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=80"
                        alt="Perlengkapan Rumah Tangga Alami"
                        class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Kami Section -->
    <section id="kontak" class="py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Info -->
                <div class="lg:col-span-6 space-y-8">
                    <div class="space-y-3">
                        <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                            KONTAK KAMI
                        </p>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                            Siap Melayani<br> Kebutuhan<br> Anda Setiap Hari
                        </h2>
                    </div>

                    <div class="space-y-4">
                        <!-- Alamat -->
                        <div class="flex items-start gap-4 p-4 rounded-xl bg-sage">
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
                        <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="flex items-center gap-4 p-4 rounded-xl bg-sage hover:bg-sage/80 transition-colors">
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
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-sage">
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

                <!-- Right Interior Image -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl overflow-hidden shadow-md aspect-[4/4.2] bg-sage">
                        <img
                            src="https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=1000&q=80"
                            alt="Suasana Hunian Asri Daryani Store"
                            class="w-full h-full object-cover"
                        >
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

                <!-- Halaman -->
                <div class="md:col-span-3 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/50">HALAMAN</p>
                    <ul class="space-y-2 text-xs text-cream/80">
                        <li><a href="#beranda" class="hover:text-cream transition-colors">Beranda</a></li>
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
