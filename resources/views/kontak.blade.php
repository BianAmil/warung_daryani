<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak — Daryani Store</title>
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
            <a href="{{ url('/') }}" class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-forest shrink-0">
                Daryani Store
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-olive">
                <a href="{{ url('/') }}" class="hover:text-forest transition-colors">Beranda</a>
                <a href="{{ url('/tentang') }}" class="hover:text-forest transition-colors">Tentang</a>
                <a href="{{ url('/produk') }}" class="hover:text-forest transition-colors">Product</a>
                <a href="{{ url('/kontak') }}" class="text-forest font-semibold underline underline-offset-8 decoration-forest/70 decoration-2">Kontak</a>
            </nav>

            <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-forest/20 text-xs font-semibold text-forest hover:bg-sage transition-colors shrink-0">
                <span>Chat WhatsApp</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-14 lg:py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-px bg-olive/50"></span>
                        <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                            KONTAK KAMI
                        </p>
                    </div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-[1.12] tracking-tight text-forest">
                        Hubungi<br> Daryani Store
                    </h1>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive max-w-md">
                        Ingin cek stok atau pesan produk? Kirim pesan lewat WhatsApp, atau kunjungi toko kami di Kalikidang, Sokaraja.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-forest text-cream text-xs font-semibold hover:bg-forest-dark transition-colors shadow-sm">
                            <span>Chat via WhatsApp</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                            </svg>
                        </a>
                        <a href="https://maps.google.com/?q=Jalan+S.+Parman,+Kalikidang,+Kec.+Sokaraja,+Kabupaten+Banyumas,+Jawa+Tengah+53181" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-forest/25 text-forest text-xs font-semibold hover:bg-sage transition-colors">
                            <span>Cari di Google Maps</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="lg:col-span-6 space-y-2">
                    <div class="rounded-2xl overflow-hidden shadow-md aspect-[4/3] bg-sage">
                        <img
                            src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80"
                            alt="Bahan Segar dan Organik Daryani Store"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <p class="text-[11px] text-olive/80">Foto ilustrasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Informasi Toko Section (Soft Sage) -->
    <section class="bg-sage py-16 lg:py-20 border-y border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-8">
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-forest">
                Informasi toko
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: WhatsApp -->
                <div class="bg-cream rounded-2xl p-6 flex flex-col justify-between gap-6 border border-forest/5">
                    <div class="space-y-2.5">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">WHATSAPP</p>
                        <h3 class="font-serif text-xl font-bold text-forest">0858-0355-3515</h3>
                        <p class="text-xs leading-relaxed text-olive">
                            Untuk tanya stok dan harga, atau membuat pesanan.
                        </p>
                    </div>
                    <div>
                        <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2 rounded-full border border-forest/20 text-forest text-xs font-semibold hover:bg-sage transition-colors">
                            <span>Mulai chat</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Alamat Toko -->
                <div class="bg-cream rounded-2xl p-6 flex flex-col justify-between gap-6 border border-forest/5">
                    <div class="space-y-2.5">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">ALAMAT TOKO</p>
                        <h3 class="font-serif text-xl font-bold text-forest">Jalan S. Parman</h3>
                        <p class="text-xs leading-relaxed text-olive">
                            Kalikidang, Kec. Sokaraja, Kabupaten Banyumas, Jawa Tengah 53181
                        </p>
                    </div>
                    <div>
                        <a href="https://maps.google.com/?q=Jalan+S.+Parman,+Kalikidang,+Kec.+Sokaraja,+Kabupaten+Banyumas,+Jawa+Tengah+53181" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2 rounded-full border border-forest/20 text-forest text-xs font-semibold hover:bg-sage transition-colors">
                            <span>Cari alamat</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 3: Jam Operasional -->
                <div class="bg-cream rounded-2xl p-6 flex flex-col justify-between gap-6 border border-forest/5">
                    <div class="space-y-2.5">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">JAM OPERASIONAL</p>
                        <h3 class="font-serif text-xl font-bold text-forest">Senin – Minggu</h3>
                        <p class="text-xs leading-relaxed text-olive">
                            08.00 – 20.00 WIB<br>
                            Konfirmasi jam saat hari libur lewat chat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pesan Lewat WhatsApp Section (Dark Forest Green) -->
    <section class="bg-forest text-cream py-20 lg:py-24 border-b border-cream/10">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Left Copy -->
                <div class="lg:col-span-4 space-y-4">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/60">
                        PESAN LEWAT WHATSAPP
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-cream">
                        Apa yang bisa kami bantu?
                    </h2>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Pilih topik untuk membuka chat dengan pesan awal yang bisa Anda edit.
                    </p>
                </div>

                <!-- Right 2 Topic Cards -->
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Topic 1 -->
                    <div class="rounded-2xl bg-white/5 border border-cream/10 p-6 flex flex-col justify-between gap-6">
                        <div class="space-y-2.5">
                            <h3 class="font-serif text-xl font-bold text-cream">Tanya stok &amp; harga</h3>
                            <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                                Sebutkan produk serta jumlah yang Anda cari agar toko dapat mengecek stok dan harga.
                            </p>
                        </div>
                        <div>
                            <a href="https://wa.me/6285803553515?text=Halo%20Daryani%20Store,%20saya%20ingin%20tanya%20stok%20dan%20harga%20produk%20..." target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-cream text-forest text-xs font-semibold hover:bg-sage transition-colors">
                                <span>Tanya ketersediaan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Topic 2 -->
                    <div class="rounded-2xl bg-white/5 border border-cream/10 p-6 flex flex-col justify-between gap-6">
                        <div class="space-y-2.5">
                            <h3 class="font-serif text-xl font-bold text-cream">Buat pesanan</h3>
                            <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                                Kirim daftar belanja dan lokasi Anda. Konfirmasi opsi ambil sendiri atau pengiriman dengan toko.
                            </p>
                        </div>
                        <div>
                            <a href="https://wa.me/6285803553515?text=Halo%20Daryani%20Store,%20saya%20ingin%20membuat%20pesanan%20..." target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-cream text-forest text-xs font-semibold hover:bg-sage transition-colors">
                                <span>Mulai pesanan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 lg:py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-5 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">
                        SEBELUM MENGHUBUNGI
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                        Pertanyaan<br> yang sering<br> diajukan
                    </h2>
                </div>

                <div class="lg:col-span-7 divide-y divide-forest/10">
                    <div class="py-5 first:pt-0 space-y-1.5">
                        <h3 class="text-xs sm:text-sm font-semibold text-forest">Bagaimana cara mengecek stok hari ini?</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-olive">
                            Kirim nama produk dan jumlah yang Anda butuhkan melalui WhatsApp. Toko akan mengonfirmasi stok dan harga.
                        </p>
                    </div>
                    <div class="py-5 space-y-1.5">
                        <h3 class="text-xs sm:text-sm font-semibold text-forest">Apakah bisa ambil langsung atau minta kirim?</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-olive">
                            Tanyakan opsi yang tersedia sebelum memesan. Jika ingin pengiriman, sertakan alamat atau area tujuan agar toko dapat mengecek jangkauan dan ongkos kirim.
                        </p>
                    </div>
                    <div class="py-5 space-y-1.5">
                        <h3 class="text-xs sm:text-sm font-semibold text-forest">Apakah bisa membayar di situs ini?</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-olive">
                            Tidak. Setelah stok dan total dikonfirmasi, ikuti petunjuk pembayaran dari toko melalui WhatsApp.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-forest text-cream pt-16 pb-10">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-cream/10">
                <div class="md:col-span-5 space-y-3">
                    <h3 class="font-serif text-2xl font-bold text-cream">Daryani Store</h3>
                    <p class="text-xs text-cream/70">Solusi rumah sehat dan asri.</p>
                </div>

                <div class="md:col-span-3 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/50">JELAJAHI</p>
                    <ul class="space-y-2 text-xs text-cream/80">
                        <li><a href="{{ url('/') }}" class="hover:text-cream transition-colors">Beranda</a></li>
                        <li><a href="{{ url('/tentang') }}" class="hover:text-cream transition-colors">Tentang</a></li>
                        <li><a href="{{ url('/produk') }}" class="hover:text-cream transition-colors">Product</a></li>
                        <li><a href="{{ url('/kontak') }}" class="hover:text-cream transition-colors">Kontak</a></li>
                    </ul>
                </div>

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
