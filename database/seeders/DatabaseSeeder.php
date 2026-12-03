<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@daryanistore.com'],
            [
                'name' => 'Admin Daryani',
                'password' => Hash::make('password'),
            ]
        );

        $settings = [
            'brand_name' => 'Daryani Store',
            'brand_tagline' => 'Solusi rumah sehat dan asri.',
            'whatsapp_number' => '6285803553515',
            'whatsapp_display' => '0858-0355-3515',
            'address_street' => 'Jalan S. Parman',
            'address_detail' => 'Kalikidang, Kec. Sokaraja, Kabupaten Banyumas, Jawa Tengah 53181',
            'hours_days' => 'Senin – Minggu',
            'hours_time' => '08.00 – 20.00 WIB',
            'color_cream' => '#F7F5EE',
            'color_sage' => '#ECEBE1',
            'color_forest' => '#1E392A',
            'color_olive' => '#5C655D',
            'hero_eyebrow' => 'ORGANIC & HEALTHY',
            'hero_title' => 'Lengkapi Rumah Anda dengan Kebaikan Alami Setiap Hari',
            'hero_description' => 'Hadirkan keseimbangan alami di dalam rumah Anda. Kami menyediakan obat herbal pilihan yang aman untuk kesehatan tubuh, media bercocok tanam yang menyegarkan suasana, serta perlengkapan rumah tangga terlengkap untuk memenuhi segala kebutuhan harian keluarga.',
            'hero_image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1000&q=80',
            'about_eyebrow' => 'TENTANG KAMI',
            'about_title' => 'Solusi Lengkap untuk Rumah Sehat dan Asri',
            'about_description' => 'Daryani Store menghadirkan lini produk Organic & Healthy untuk mendukung gaya hidup sehat keluarga Anda. Kami menyediakan ragam obat herbal alami, media tanam berkualitas untuk pekarangan hijau, serta kebutuhan harian rumah tangga terlengkap dengan harga terjangkau dan pelayanan terpercaya.',
            'about_hero_title' => 'Kenali Daryani Store',
            'about_hero_subtitle' => 'Dari Sokaraja, kami menyediakan produk herbal, media tanam, dan perlengkapan rumah tangga untuk kebutuhan sehari-hari.',
            'product_eyebrow' => 'OUR PRODUCT',
            'product_title' => 'Pilihan Terbaik untuk Kesehatan dan Hunian Anda',
            'contact_eyebrow' => 'KONTAK KAMI',
            'contact_title' => 'Siap Melayani Kebutuhan Anda Setiap Hari',
            'contact_hero_title' => 'Hubungi Daryani Store',
            'contact_hero_desc' => 'Ingin cek stok atau pesan produk? Kirim pesan lewat WhatsApp, atau kunjungi toko kami di Kalikidang, Sokaraja.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        $products = [
            [
                'slug' => 'media-tanam-serbaguna',
                'name' => 'Media Tanam Serbaguna',
                'category' => 'MEDIA TANAM',
                'category_label' => 'Media Tanam',
                'short_desc' => 'Media untuk menanam di pot atau menyiapkan tanaman di pekarangan.',
                'hero_desc' => 'Pilihan media tanam untuk menyiapkan pot, memindahkan bibit, atau melengkapi campuran tanam di pekarangan.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Media tanam yang ditujukan untuk berkebun di rumah. Gunakan pada pot berlubang drainase dan sesuaikan pilihan media dengan jenis tanaman Anda.',
                'steps' => ['Siapkan pot dengan lubang drainase.', 'Isi pot dengan media, lalu tanam atau pindahkan bibit.', 'Siram sesuai kebutuhan tanaman dan cek kelembapan media.'],
                'storage_note' => 'Simpan kemasan tertutup di tempat kering dan ikuti petunjuk pada label produk.',
                'specs' => ['Kategori' => 'Media tanam', 'Kegunaan' => 'Pot, bibit, dan pekarangan', 'Komposisi' => 'Konfirmasi dengan toko', 'Ukuran kemasan' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Apakah media ini dapat digunakan untuk pot?', 'a' => 'Produk ini ditujukan untuk berkebun di pot. Pilih media yang sesuai dengan kebutuhan jenis tanaman Anda.'],
                    ['q' => 'Bagaimana cara mengetahui komposisi dan ukuran aktual?', 'a' => 'Mintalah informasi atau foto label kemasan kepada toko sebelum memesan.'],
                    ['q' => 'Apakah saya bisa membayar di situs ini?', 'a' => 'Tidak. Toko akan mengonfirmasi total dan petunjuk pembayaran melalui WhatsApp.'],
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'seduhan-jahe',
                'name' => 'Seduhan Jahe',
                'category' => 'HERBAL ALAMI',
                'category_label' => 'Herbal Alami',
                'short_desc' => 'Seduhan berbahan jahe dengan rasa hangat untuk dinikmati sehari-hari.',
                'hero_desc' => 'Minuman herbal berbahan jahe pilihan dengan rasa hangat alami untuk menemani waktu santai dan menjaga kebugaran.',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Seduhan herbal praktis untuk dinikmati hangat maupun dingin. Cocok disajikan di pagi atau sore hari.',
                'steps' => ['Siapkan satu takaran seduhan jahe ke dalam cangkir.', 'Tuangkan air panas secukupnya lalu aduk hingga larut merata.', 'Diamkan sejenak hingga hangat dan siap dinikmati.'],
                'storage_note' => 'Simpan di tempat sejuk dan kering, jauhkan dari paparan sinar matahari langsung.',
                'specs' => ['Kategori' => 'Herbal alami', 'Kegunaan' => 'Minuman hangat harian', 'Komposisi' => 'Konfirmasi dengan toko', 'Ukuran kemasan' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Apakah seduhan ini mengandung pemanis tambahan?', 'a' => 'Silakan tanyakan detail komposisi atau foto label kemasan kepada toko melalui WhatsApp.'],
                    ['q' => 'Bagaimana cara mengetahui tanggal kedaluwarsa?', 'a' => 'Toko akan menginformasikan tanggal kedaluwarsa dan stok terbaru saat konfirmasi pesanan.'],
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'kain-lap-katun',
                'name' => 'Kain Lap Katun',
                'category' => 'RUMAH TANGGA',
                'category_label' => 'Rumah Tangga',
                'short_desc' => 'Kain lap untuk mengelap meja dan membersihkan area dapur.',
                'hero_desc' => 'Kain lap berbahan katun lembut dengan daya serap baik untuk menjaga kebersihan meja makan dan area dapur.',
                'image' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Perlengkapan rumah tangga harian yang mudah dicuci dan digunakan berulang kali untuk berbagai permukaan.',
                'steps' => ['Gunakan dalam kondisi kering untuk mengelap debu atau piring.', 'Basahi sedikit dengan air untuk membersihkan noda di meja atau dapur.', 'Cuci bersih setelah digunakan dan jemur hingga kering.'],
                'storage_note' => 'Simpan di tempat kering dalam keadaan bersih agar tetap higienis.',
                'specs' => ['Kategori' => 'Rumah tangga', 'Kegunaan' => 'Membersihkan meja dan dapur', 'Bahan' => 'Katun', 'Ukuran' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Apakah tersedia pilihan warna atau paket isi?', 'a' => 'Ya, silakan tanyakan ketersediaan warna dan paket isi kepada toko melalui WhatsApp.'],
                ],
                'sort_order' => 3,
            ],
            [
                'slug' => 'cocopeat',
                'name' => 'Cocopeat',
                'category' => 'MEDIA TANAM',
                'category_label' => 'Media Tanam',
                'short_desc' => 'Media berbahan sabut kelapa untuk digunakan sebagai campuran tanam.',
                'hero_desc' => 'Media tanam organik dari serbuk sabut kelapa yang membantu menjaga kelembapan akar dan menggemburkan campuran tanah.',
                'image' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Cocok digunakan sebagai campuran media tanam pot, persemaian bibit, maupun tanaman hias indoor dan outdoor.',
                'steps' => ['Basahi cocopeat jika masih dalam kondisi padat hingga mengembang.', 'Campurkan dengan tanah atau kompos sesuai kebutuhan tanaman.', 'Masukkan ke dalam pot dan tanam bibit seperti biasa.'],
                'storage_note' => 'Simpan sisa cocopeat di tempat teduh dan kering dalam kemasan tertutup.',
                'specs' => ['Kategori' => 'Media tanam', 'Kegunaan' => 'Campuran media & persemaian', 'Bahan' => 'Sabut kelapa alami', 'Ukuran kemasan' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Apakah cocopeat bisa langsung dipakai tanpa campuran?', 'a' => 'Bisa untuk persemaian, namun untuk tanaman pot disarankan dicampur dengan kompos atau sekam.'],
                ],
                'sort_order' => 4,
            ],
            [
                'slug' => 'seduhan-serai',
                'name' => 'Seduhan Serai',
                'category' => 'HERBAL ALAMI',
                'category_label' => 'Herbal Alami',
                'short_desc' => 'Seduhan beraroma serai untuk dinikmati sebagai minuman hangat.',
                'hero_desc' => 'Minuman herbal beraroma serai yang menenangkan, cocok dinikmati hangat untuk membantu tubuh terasa lebih rileks.',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Minuman herbal praktis dengan aroma serai alami yang menyegarkan untuk dinikmati setiap hari.',
                'steps' => ['Masukkan takaran seduhan serai ke dalam gelas atau cangkir.', 'Seduh dengan air panas secukupnya dan aduk perlahan.', 'Nikmati selagi hangat untuk sensasi aroma yang menenangkan.'],
                'storage_note' => 'Tutup rapat kemasan setelah digunakan dan simpan di tempat yang kering.',
                'specs' => ['Kategori' => 'Herbal alami', 'Kegunaan' => 'Minuman herbal hangat', 'Komposisi' => 'Konfirmasi dengan toko', 'Ukuran kemasan' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Kapan waktu terbaik menikmati seduhan serai?', 'a' => 'Dapat dinikmati kapan saja, terutama saat pagi atau malam hari untuk membantu tubuh rileks.'],
                ],
                'sort_order' => 5,
            ],
            [
                'slug' => 'sikat-pembersih-kayu',
                'name' => 'Sikat Pembersih Kayu',
                'category' => 'RUMAH TANGGA',
                'category_label' => 'Rumah Tangga',
                'short_desc' => 'Sikat bergagang kayu untuk membersihkan peralatan rumah tangga.',
                'hero_desc' => 'Sikat pembersih dengan gagang kayu ergonomis dan bulu sikat kuat untuk membersihkan peralatan dapur maupun sudut rumah.',
                'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1000&q=80',
                'thumbs' => [
                    'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1545241047-6083a3684587?auto=format&fit=crop&w=800&q=80',
                ],
                'usage_intro' => 'Alat pembersih ramah lingkungan dengan gagang kayu yang nyaman digenggam untuk pemakaian harian.',
                'steps' => ['Basahi bulu sikat dan tambahkan sabun pembersih secukupnya.', 'Gosok perlahan pada peralatan atau permukaan yang ingin dibersihkan.', 'Bilas sikat hingga bersih dan gantung atau tiriskan hingga kering.'],
                'storage_note' => 'Simpan di tempat kering agar gagang kayu tetap awet dan tidak lembap.',
                'specs' => ['Kategori' => 'Rumah tangga', 'Kegunaan' => 'Membersihkan peralatan dapur', 'Bahan' => 'Kayu & bulu sikat', 'Ukuran' => 'Konfirmasi dengan toko', 'Stok & harga' => 'Tanyakan via WhatsApp'],
                'faqs' => [
                    ['q' => 'Apakah aman untuk peralatan dapur anti lengket?', 'a' => 'Gunakan dengan tekanan ringan dan tanyakan jenis bulu sikat yang tersedia kepada toko.'],
                ],
                'sort_order' => 6,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
