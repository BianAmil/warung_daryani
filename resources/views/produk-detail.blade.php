<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — {{ $s['brand_name'] ?? 'Daryani Store' }}</title>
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
            <a href="{{ url('/') }}" class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-forest shrink-0">
                Daryani Store
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-olive">
                <a href="{{ url('/') }}" class="hover:text-forest transition-colors">Beranda</a>
                <a href="{{ url('/tentang') }}" class="hover:text-forest transition-colors">Tentang</a>
                <a href="{{ url('/produk') }}" class="text-forest font-semibold underline underline-offset-8 decoration-forest/70 decoration-2">Product</a>
                <a href="{{ url('/kontak') }}" class="hover:text-forest transition-colors">Kontak</a>
            </nav>

            <a href="https://wa.me/6285803553515" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-forest/20 text-xs font-semibold text-forest hover:bg-sage transition-colors shrink-0">
                <span>Chat WhatsApp</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Product Detail Hero -->
    <section class="pt-8 pb-16 lg:pb-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-6">
            <!-- Back & Breadcrumb -->
            <div class="space-y-1.5">
                <a href="{{ url('/produk') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-forest hover:text-olive transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke katalog</span>
                </a>
                <p class="text-[11px] text-olive">
                    <a href="{{ url('/produk') }}" class="hover:underline">Katalog</a>
                    <span class="mx-1.5">/</span>
                    <span>{{ $product->category_label }}</span>
                    <span class="mx-1.5">/</span>
                    <span class="text-forest font-medium">{{ $product->name }}</span>
                </p>
            </div>

            <!-- 2-Column Product Showcase -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Left Gallery -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-2xl overflow-hidden bg-sage aspect-[4/3] shadow-sm">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($product->thumbs ?? [] as $thumb)
                        <div class="rounded-xl overflow-hidden bg-sage aspect-[16/10]">
                            <img
                                src="{{ $thumb }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-olive/80">
                        Foto ilustrasi &middot; Kemasan dan ukuran aktual dapat berbeda.
                    </p>
                </div>

                <!-- Right Product Info -->
                <div class="lg:col-span-6 lg:pt-2 space-y-6">
                    <div class="space-y-3">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">
                            {{ $product->category }} / CONTOH PRODUK
                        </p>
                        <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-[1.12] tracking-tight text-forest">
                            {{ $product->name }}
                        </h1>
                        <p class="text-sm sm:text-[15px] leading-relaxed text-olive max-w-lg">
                            {{ $product->hero_desc }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-forest/10 space-y-4">
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-forest">Harga &amp; ketersediaan</p>
                            <p class="text-xs text-olive leading-relaxed">
                                Tanyakan harga, stok, serta pilihan ukuran kemasan kepada toko melalui WhatsApp.
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            <a href="https://wa.me/{{ $s['whatsapp_number'] ?? '6285803553515' }}?text={{ urlencode('Halo ' . ($s['brand_name'] ?? 'Daryani Store') . ', saya ingin memesan ' . $product->name) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-forest text-cream text-xs font-semibold hover:bg-forest-dark transition-colors shadow-sm">
                                <span>Pesan via WhatsApp</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                                </svg>
                            </a>
                            <p class="text-[11px] text-olive">
                                Chat akan terbuka dengan nama produk. Pemesanan dan pembayaran diselesaikan di WhatsApp.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Informasi Produk & Spesifikasi (Soft Sage) -->
    <section class="bg-sage py-16 lg:py-20 border-y border-forest/5">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <!-- Left: Deskripsi dan cara pakai -->
                <div class="lg:col-span-6 space-y-5">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">
                        INFORMASI PRODUK
                    </p>
                    <h2 class="font-serif text-3xl font-bold text-forest">
                        Deskripsi dan cara pakai
                    </h2>
                    <p class="text-xs sm:text-sm leading-relaxed text-olive">
                        {{ $product->usage_intro }}
                    </p>
                    <ol class="space-y-2.5 pt-1">
                        @foreach ($product->steps ?? [] as $index => $step)
                        <li class="flex items-start gap-3 text-xs sm:text-sm text-forest">
                            <span class="font-semibold text-olive shrink-0">{{ sprintf('%02d', $index + 1) }}</span>
                            <span>{{ $step }}</span>
                        </li>
                        @endforeach
                    </ol>
                    <p class="text-[11px] text-olive pt-2">
                        {{ $product->storage_note }}
                    </p>
                </div>

                <!-- Right: Spesifikasi -->
                <div class="lg:col-span-6 space-y-5 lg:pt-6">
                    <h3 class="font-serif text-2xl font-bold text-forest">
                        Spesifikasi
                    </h3>
                    <div class="divide-y divide-forest/10 border-t border-b border-forest/10">
                        @foreach ($product->specs ?? [] as $label => $value)
                        <div class="py-3.5 flex items-center justify-between gap-4 text-xs sm:text-sm">
                            <span class="font-medium text-forest">{{ $label }}</span>
                            <span class="text-olive text-right">{{ $value }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pemesanan Section (Dark Forest Green) -->
    <section class="bg-forest text-cream py-16 lg:py-20 border-b border-cream/10">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-cream/15">
                <div class="space-y-2.5">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-cream/60">
                        PEMESANAN
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-cream">
                        Pesan langsung lewat WhatsApp
                    </h2>
                </div>
                <div>
                    <a href="https://wa.me/6285803553515?text={{ urlencode('Halo Daryani Store, saya ingin memesan ' . $product['name']) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-cream text-forest text-xs font-semibold hover:bg-sage transition-colors">
                        <span>Buka WhatsApp</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-2">
                    <h3 class="font-serif text-lg font-bold text-cream">Sebutkan produk</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Kirim nama produk dan jumlah yang Anda butuhkan.
                    </p>
                </div>
                <div class="space-y-2">
                    <h3 class="font-serif text-lg font-bold text-cream">Konfirmasi total</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Tanyakan harga, stok, dan pilihan pengiriman.
                    </p>
                </div>
                <div class="space-y-2">
                    <h3 class="font-serif text-lg font-bold text-cream">Selesaikan pesanan</h3>
                    <p class="text-xs sm:text-sm leading-relaxed text-cream/75">
                        Ikuti petunjuk pembayaran yang diberikan toko.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Produk Section -->
    <section class="py-16 lg:py-20">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-5 space-y-3">
                    <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-olive">
                        FAQ PRODUK
                    </p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-forest">
                        Yang sering<br> ditanyakan
                    </h2>
                </div>

                <div class="lg:col-span-7 divide-y divide-forest/10">
                    @foreach ($product->faqs ?? [] as $faq)
                    <div class="py-5 first:pt-0 space-y-1.5">
                        <h3 class="text-xs sm:text-sm font-semibold text-forest">{{ $faq['q'] ?? '' }}</h3>
                        <p class="text-xs sm:text-sm leading-relaxed text-olive">{{ $faq['a'] ?? '' }}</p>
                    </div>
                    @endforeach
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
