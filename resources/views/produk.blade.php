<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk — Daryani Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '{{ $s['color_cream'] ?? '#F7F5EE' }}',
                        sage: '{{ $s['color_sage'] ?? '#ECEBE1' }}',
                        forest: '{{ $s['color_forest'] ?? '#1E392A' }}',
                        'forest-dark': '#162B1F',
                        olive: '{{ $s['color_olive'] ?? '#5C655D' }}',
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
                <a href="{{ url('/tentang') }}" class="hover:text-forest transition-colors">Tentang</a>
                <a href="{{ url('/produk') }}" class="text-forest font-semibold underline underline-offset-8 decoration-forest/70 decoration-2">Product</a>
                <a href="{{ url('/kontak') }}" class="hover:text-forest transition-colors">Kontak</a>
            </nav>

            <!-- Chat WhatsApp CTA -->
            <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-forest/20 text-xs font-semibold text-forest hover:bg-sage transition-colors shrink-0">
                <span>Chat WhatsApp</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-sage py-14 lg:py-20 border-b border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-6 space-y-5">
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-olive">
                        KATALOG DARYANI STORE
                    </p>
                    <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-[1.12] tracking-tight text-forest">
                        Pilihan untuk rumah sehat dan asri
                    </h1>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-olive max-w-md">
                        Jelajahi produk herbal, media tanam, dan perlengkapan rumah tangga. Pemesanan dilakukan melalui WhatsApp.
                    </p>
                </div>

                <!-- Right Image -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl overflow-hidden shadow-md aspect-[16/10] bg-cream">
                        <img
                            src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1200&q=80"
                            alt="Katalog Produk Daryani Store"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jelajahi Produk Section -->
    <section class="py-20 lg:py-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-forest/10 pb-6">
                <div class="space-y-1.5">
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-forest">
                        Jelajahi produk
                    </h2>
                    <p class="text-xs text-olive">
                        6 contoh produk &middot; Foto ilustrasi
                    </p>
                </div>
                <p class="text-xs text-olive">
                    Tanyakan harga dan ketersediaan melalui WhatsApp.
                </p>
            </div>

            <!-- 3x2 Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-12">
                @foreach ($products as $item)
                <div class="space-y-4 group">
                    <a href="{{ url('/produk/' . $item->slug) }}" class="block rounded-2xl overflow-hidden bg-sage aspect-[4/3]">
                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->name }}"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                        >
                    </a>
                    <div class="space-y-2">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">{{ $item->category }}</p>
                        <h3 class="font-serif text-xl font-bold text-forest">{{ $item->name }}</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-olive">
                            {{ $item->short_desc }}
                        </p>
                    </div>
                    <div class="pt-1">
                        <a href="{{ url('/produk/' . $item->slug) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full {{ $loop->first ? 'bg-forest text-cream hover:bg-forest-dark' : 'border border-forest/20 text-forest hover:bg-sage' }} text-xs font-semibold transition-colors">
                            <span>Lihat detail</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Cara Pesan via WhatsApp Section (Dark Forest Green) -->
    <section class="bg-forest text-cream py-20 lg:py-24 border-b border-cream/10">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-12">
            <!-- Header Row -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-cream/15">
                <div class="space-y-3">
                    <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-cream/60">
                        PEMESANAN
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-cream">
                        Cara pesan via WhatsApp
                    </h2>
                </div>
                <div>
                    <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-cream text-forest text-xs font-semibold hover:bg-sage transition-colors">
                        <span>Hubungi toko via WhatsApp</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- 3 Steps -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-2.5">
                    <p class="text-xs font-semibold text-cream/50">01</p>
                    <h3 class="font-serif text-xl font-bold text-cream">Pilih produk</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Sebutkan nama produk dan jumlah yang Anda inginkan.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <p class="text-xs font-semibold text-cream/50">02</p>
                    <h3 class="font-serif text-xl font-bold text-cream">Konfirmasi total</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Tanyakan harga, stok, dan opsi pengiriman kepada toko.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <p class="text-xs font-semibold text-cream/50">03</p>
                    <h3 class="font-serif text-xl font-bold text-cream">Selesaikan di chat</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Ikuti petunjuk pembayaran yang diberikan melalui WhatsApp.
                    </p>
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
                        <li><a href="{{ url('/produk') }}" class="hover:text-cream transition-colors">Product</a></li>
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
