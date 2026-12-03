<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/produk', function () {
    return view('produk', ['products' => getDaryaniProducts()]);
});

Route::get('/produk/{slug}', function (string $slug) {
    $products = getDaryaniProducts();
    abort_unless(isset($products[$slug]), 404);

    return view('produk-detail', [
        'slug' => $slug,
        'product' => $products[$slug],
    ]);
});

Route::get('/kontak', function () {
    return view('kontak');
});

function getDaryaniProducts(): array
{
    return [
        'media-tanam-serbaguna' => [
            'category' => 'MEDIA TANAM',
            'category_label' => 'Media Tanam',
            'name' => 'Media Tanam Serbaguna',
            'short_desc' => 'Media untuk menanam di pot atau menyiapkan tanaman di pekarangan.',
            'hero_desc' => 'Pilihan media tanam untuk menyiapkan pot, memindahkan bibit, atau melengkapi campuran tanam di pekarangan.',
            'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Media tanam yang ditujukan untuk berkebun di rumah. Gunakan pada pot berlubang drainase dan sesuaikan pilihan media dengan jenis tanaman Anda.',
            'steps' => [
                'Siapkan pot dengan lubang drainase.',
                'Isi pot dengan media, lalu tanam atau pindahkan bibit.',
                'Siram sesuai kebutuhan tanaman dan cek kelembapan media.',
            ],
            'storage_note' => 'Simpan kemasan tertutup di tempat kering dan ikuti petunjuk pada label produk.',
            'specs' => [
                'Kategori' => 'Media tanam',
                'Kegunaan' => 'Pot, bibit, dan pekarangan',
                'Komposisi' => 'Konfirmasi dengan toko',
                'Ukuran kemasan' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Apakah media ini dapat digunakan untuk pot?',
                    'a' => 'Produk ini ditujukan untuk berkebun di pot. Pilih media yang sesuai dengan kebutuhan jenis tanaman Anda.',
                ],
                [
                    'q' => 'Bagaimana cara mengetahui komposisi dan ukuran aktual?',
                    'a' => 'Mintalah informasi atau foto label kemasan kepada toko sebelum memesan.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
        'seduhan-jahe' => [
            'category' => 'HERBAL ALAMI',
            'category_label' => 'Herbal Alami',
            'name' => 'Seduhan Jahe',
            'short_desc' => 'Seduhan berbahan jahe dengan rasa hangat untuk dinikmati sehari-hari.',
            'hero_desc' => 'Minuman herbal berbahan jahe pilihan dengan rasa hangat alami untuk menemani waktu santai dan menjaga kebugaran.',
            'image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Seduhan herbal praktis untuk dinikmati hangat maupun dingin. Cocok disajikan di pagi atau sore hari.',
            'steps' => [
                'Siapkan satu takaran seduhan jahe ke dalam cangkir.',
                'Tuangkan air panas secukupnya lalu aduk hingga larut merata.',
                'Diamkan sejenak hingga hangat dan siap dinikmati.',
            ],
            'storage_note' => 'Simpan di tempat sejuk dan kering, jauhkan dari paparan sinar matahari langsung.',
            'specs' => [
                'Kategori' => 'Herbal alami',
                'Kegunaan' => 'Minuman hangat harian',
                'Komposisi' => 'Konfirmasi dengan toko',
                'Ukuran kemasan' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Apakah seduhan ini mengandung pemanis tambahan?',
                    'a' => 'Silakan tanyakan detail komposisi atau foto label kemasan kepada toko melalui WhatsApp.',
                ],
                [
                    'q' => 'Bagaimana cara mengetahui tanggal kedaluwarsa?',
                    'a' => 'Toko akan menginformasikan tanggal kedaluwarsa dan stok terbaru saat konfirmasi pesanan.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
        'kain-lap-katun' => [
            'category' => 'RUMAH TANGGA',
            'category_label' => 'Rumah Tangga',
            'name' => 'Kain Lap Katun',
            'short_desc' => 'Kain lap untuk mengelap meja dan membersihkan area dapur.',
            'hero_desc' => 'Kain lap berbahan katun lembut dengan daya serap baik untuk menjaga kebersihan meja makan dan area dapur.',
            'image' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Perlengkapan rumah tangga harian yang mudah dicuci dan digunakan berulang kali untuk berbagai permukaan.',
            'steps' => [
                'Gunakan dalam kondisi kering untuk mengelap debu atau piring.',
                'Basahi sedikit dengan air untuk membersihkan noda di meja atau dapur.',
                'Cuci bersih setelah digunakan dan jemur hingga kering.',
            ],
            'storage_note' => 'Simpan di tempat kering dalam keadaan bersih agar tetap higienis.',
            'specs' => [
                'Kategori' => 'Rumah tangga',
                'Kegunaan' => 'Membersihkan meja dan dapur',
                'Bahan' => 'Katun (konfirmasi motif/warna)',
                'Ukuran' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Apakah tersedia pilihan warna atau paket isi?',
                    'a' => 'Ya, silakan tanyakan ketersediaan warna dan paket isi kepada toko melalui WhatsApp.',
                ],
                [
                    'q' => 'Apakah kain lap mudah menyerap air?',
                    'a' => 'Kain berbahan katun dirancang memiliki daya serap baik untuk keperluan dapur sehari-hari.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
        'cocopeat' => [
            'category' => 'MEDIA TANAM',
            'category_label' => 'Media Tanam',
            'name' => 'Cocopeat',
            'short_desc' => 'Media berbahan sabut kelapa untuk digunakan sebagai campuran tanam.',
            'hero_desc' => 'Media tanam organik dari serbuk sabut kelapa yang membantu menjaga kelembapan akar dan menggemburkan campuran tanah.',
            'image' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Cocok digunakan sebagai campuran media tanam pot, persemaian bibit, maupun tanaman hias indoor dan outdoor.',
            'steps' => [
                'Basahi cocopeat jika masih dalam kondisi padat hingga mengembang.',
                'Campurkan dengan tanah atau kompos sesuai kebutuhan tanaman.',
                'Masukkan ke dalam pot dan tanam bibit seperti biasa.',
            ],
            'storage_note' => 'Simpan sisa cocopeat di tempat teduh dan kering dalam kemasan tertutup.',
            'specs' => [
                'Kategori' => 'Media tanam',
                'Kegunaan' => 'Campuran media & persemaian',
                'Bahan' => 'Sabut kelapa alami',
                'Ukuran kemasan' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Apakah cocopeat bisa langsung dipakai tanpa campuran?',
                    'a' => 'Bisa untuk persemaian, namun untuk tanaman pot disarankan dicampur dengan kompos atau sekam.',
                ],
                [
                    'q' => 'Berapa berat atau ukuran kemasan yang tersedia?',
                    'a' => 'Silakan konfirmasi ukuran kemasan yang tersedia kepada toko melalui WhatsApp.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
        'seduhan-serai' => [
            'category' => 'HERBAL ALAMI',
            'category_label' => 'Herbal Alami',
            'name' => 'Seduhan Serai',
            'short_desc' => 'Seduhan beraroma serai untuk dinikmati sebagai minuman hangat.',
            'hero_desc' => 'Minuman herbal beraroma serai yang menenangkan, cocok dinikmati hangat untuk membantu tubuh terasa lebih rileks.',
            'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Minuman herbal praktis dengan aroma serai alami yang menyegarkan untuk dinikmati setiap hari.',
            'steps' => [
                'Masukkan takaran seduhan serai ke dalam gelas atau cangkir.',
                'Seduh dengan air panas secukupnya dan aduk perlahan.',
                'Nikmati selagi hangat untuk sensasi aroma yang menenangkan.',
            ],
            'storage_note' => 'Tutup rapat kemasan setelah digunakan dan simpan di tempat yang kering.',
            'specs' => [
                'Kategori' => 'Herbal alami',
                'Kegunaan' => 'Minuman herbal hangat',
                'Komposisi' => 'Konfirmasi dengan toko',
                'Ukuran kemasan' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Kapan waktu terbaik menikmati seduhan serai?',
                    'a' => 'Dapat dinikmati kapan saja, terutama saat pagi atau malam hari untuk membantu tubuh rileks.',
                ],
                [
                    'q' => 'Bagaimana cara mengetahui detail komposisi?',
                    'a' => 'Anda dapat meminta foto label kemasan kepada toko melalui WhatsApp sebelum memesan.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
        'sikat-pembersih-kayu' => [
            'category' => 'RUMAH TANGGA',
            'category_label' => 'Rumah Tangga',
            'name' => 'Sikat Pembersih Kayu',
            'short_desc' => 'Sikat bergagang kayu untuk membersihkan peralatan rumah tangga.',
            'hero_desc' => 'Sikat pembersih dengan gagang kayu ergonomis dan bulu sikat kuat untuk membersihkan peralatan dapur maupun sudut rumah.',
            'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1000&q=80',
            'thumbs' => [
                'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=800&q=80',
            ],
            'usage_intro' => 'Alat pembersih ramah lingkungan dengan gagang kayu yang nyaman digenggam untuk pemakaian harian.',
            'steps' => [
                'Basahi bulu sikat dan tambahkan sabun pembersih secukupnya.',
                'Gosok perlahan pada peralatan atau permukaan yang ingin dibersihkan.',
                'Bilas sikat hingga bersih dan gantung atau tiriskan hingga kering.',
            ],
            'storage_note' => 'Simpan di tempat kering agar gagang kayu tetap awet dan tidak lembap.',
            'specs' => [
                'Kategori' => 'Rumah tangga',
                'Kegunaan' => 'Membersihkan peralatan dapur',
                'Bahan' => 'Kayu & bulu sikat',
                'Ukuran' => 'Konfirmasi dengan toko',
                'Stok & harga' => 'Tanyakan via WhatsApp',
            ],
            'faqs' => [
                [
                    'q' => 'Apakah aman untuk peralatan dapur anti lengket?',
                    'a' => 'Gunakan dengan tekanan ringan dan tanyakan jenis bulu sikat yang tersedia kepada toko.',
                ],
                [
                    'q' => 'Bagaimana cara merawat gagang kayunya?',
                    'a' => 'Setelah dipakai, bilas dan keringkan di tempat berventilasi agar kayu tidak berjamur.',
                ],
                [
                    'q' => 'Apakah saya bisa membayar di situs ini?',
                    'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.',
                ],
            ],
        ],
    ];
}
