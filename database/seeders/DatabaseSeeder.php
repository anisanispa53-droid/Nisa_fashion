<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WaClick;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin & Customer)
        User::updateOrCreate(
            ['email' => 'nisa@nisafashion.com'],
            [
                'name' => 'Nisa (Owner & Admin)',
                'email' => 'nisa@nisafashion.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&auto=format&fit=crop&q=80',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'customer@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '081987654321',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&auto=format&fit=crop&q=80',
            ]
        );

        // 2. Kategori Pakaian Wanita (5 Kategori)
        $categoriesData = [
            [
                'name' => 'Dress',
                'slug' => 'dress',
                'description' => 'Koleksi gaun pesta anggun, midi dress kasual, dan gamis modern berpotongan elegan.',
                'icon' => 'fa-female',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Blouse & Atasan',
                'slug' => 'blouse-atasan',
                'description' => 'Kemeja kantor chic, blouse satin lembut, tunik katun, dan atasan kasual trendi.',
                'icon' => 'fa-tshirt',
                'image' => 'https://images.unsplash.com/photo-1551803091-e20673f15770?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Rok & Kulot',
                'slug' => 'rok-kulot',
                'description' => 'Bawahan nyaman dari rok plisket premium, rok A-line, hingga celana kulot linen berkelas.',
                'icon' => 'fa-socks',
                'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Outer & Cardigan',
                'slug' => 'outer-cardigan',
                'description' => 'Blazer semi-formal, cardigan rajut Korea yang lembut, dan trench coat modern.',
                'icon' => 'fa-vest',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Hijab & Aksesoris',
                'slug' => 'hijab-aksesoris',
                'description' => 'Pashmina silk premium, voal watershine motif, dan aksesoris bros eksklusif.',
                'icon' => 'fa-gem',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?w=600&auto=format&fit=crop&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Produk Pakaian Wanita (10 Produk)
        // 3 produk bertanda is_trending = true
        // 4 produk bertanda is_bestseller = true
        $productsData = [
            [
                'category_id' => $categories['dress']->id,
                'name' => 'Aurora Floral Midi Dress Pastel',
                'slug' => 'aurora-floral-midi-dress-pastel',
                'description' => 'Midi dress bermotif floral lembut dengan kerah vintage dan tali serut di pinggang. Terbuat dari katun viscose premium yang sangat adem dan jatuh di badan. Sempurna untuk acara piknik santai atau semi-formal.',
                'price' => 285000,
                'discount_price' => 199500,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.9,
                'reviews_count' => 38,
                'views_count' => 340,
                'wa_clicks_count' => 64,
                'is_trending' => true,
                'is_bestseller' => true,
                'stock' => 45,
            ],
            [
                'category_id' => $categories['blouse-atasan']->id,
                'name' => 'Seraphina Silk Blouse Lavender',
                'slug' => 'seraphina-silk-blouse-lavender',
                'description' => 'Blouse sutra sintetis lembut dengan sentuhan warna lavender pastel. Memiliki aksen pleated di pergelangan tangan dan kerah shanghai minimalis. Sangat elegan dipadukan dengan celana bahan atau rok plisket.',
                'price' => 220000,
                'discount_price' => 165000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1551803091-e20673f15770?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.8,
                'reviews_count' => 29,
                'views_count' => 260,
                'wa_clicks_count' => 42,
                'is_trending' => true,
                'is_bestseller' => false,
                'stock' => 30,
            ],
            [
                'category_id' => $categories['outer-cardigan']->id,
                'name' => 'Celestia Linen Outerwear Dusty Pink',
                'slug' => 'celestia-linen-outerwear-dusty-pink',
                'description' => 'Outer berpotongan longgar dengan bahan rami linen premium berserat alami. Dilengkapi saku samping fungsional dan detail kancing batok kelapa estetis. Nyaman dipakai seharian tanpa gerah.',
                'price' => 310000,
                'discount_price' => 232500,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&auto=format&fit=crop&q=80',
                'rating' => 5.0,
                'reviews_count' => 52,
                'views_count' => 410,
                'wa_clicks_count' => 78,
                'is_trending' => true,
                'is_bestseller' => true,
                'stock' => 25,
            ],
            [
                'category_id' => $categories['rok-kulot']->id,
                'name' => 'Bellisima Flared Pleated Skirt Rose',
                'slug' => 'bellisima-flared-pleated-skirt-rose',
                'description' => 'Rok plisket lipit kecil rapi dengan bahan ceruty babydoll berlapis furing tebal tidak menerawang. Pinggang full karet elastis yang sangat nyaman saat bergerak.',
                'price' => 195000,
                'discount_price' => 149000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.9,
                'reviews_count' => 61,
                'views_count' => 380,
                'wa_clicks_count' => 85,
                'is_trending' => false,
                'is_bestseller' => true,
                'stock' => 60,
            ],
            [
                'category_id' => $categories['hijab-aksesoris']->id,
                'name' => 'Valerie Premium Silk Voal Square Hijab',
                'slug' => 'valerie-premium-silk-voal-square-hijab',
                'description' => 'Jilbab segi empat 115x115 cm berbahan voal silk glowing mewah namun tegak paripurna di dahi. Tidak dengung di telinga dan memiliki finishing laser-cut rapi di keempat sisinya.',
                'price' => 125000,
                'discount_price' => 89000,
                'sizes' => 'All Size',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?w=800&auto=format&fit=crop&q=80',
                'rating' => 5.0,
                'reviews_count' => 94,
                'views_count' => 520,
                'wa_clicks_count' => 112,
                'is_trending' => false,
                'is_bestseller' => true,
                'stock' => 100,
            ],
            [
                'category_id' => $categories['dress']->id,
                'name' => 'Elegance Tiered Maxi Dress Emerald',
                'slug' => 'elegance-tiered-maxi-dress-emerald',
                'description' => 'Gaun terusan panjang berundak (tiered) dengan warna hijau zamrud yang mewah. Cocok untuk busana kondangan, wisuda, atau pengajian keluarga besar.',
                'price' => 350000,
                'discount_price' => 275000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.9,
                'reviews_count' => 24,
                'views_count' => 210,
                'wa_clicks_count' => 38,
                'is_trending' => false,
                'is_bestseller' => false,
                'stock' => 18,
            ],
            [
                'category_id' => $categories['outer-cardigan']->id,
                'name' => 'Chloe Korean Knitted Cardigan Cream',
                'slug' => 'chloe-korean-knitted-cardigan-cream',
                'description' => 'Cardigan rajut halus gaya Korea dengan aksen kancing mutiara vintage. Tekstur rajutan timbul yang lembut di kulit dan cocok untuk suasana ber-AC.',
                'price' => 240000,
                'discount_price' => 185000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.8,
                'reviews_count' => 37,
                'views_count' => 290,
                'wa_clicks_count' => 47,
                'is_trending' => false,
                'is_bestseller' => false,
                'stock' => 35,
            ],
            [
                'category_id' => $categories['rok-kulot']->id,
                'name' => 'Aria Highwaist Linen Culottes Khaki',
                'slug' => 'aria-highwaist-linen-culottes-khaki',
                'description' => 'Celana kulot potongan lurus highwaist yang memberikan efek kaki jenjang. Dilengkapi ban pinggang rapi dan resleting depan dengan kancing kait tersembunyi.',
                'price' => 210000,
                'discount_price' => 159000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.9,
                'reviews_count' => 28,
                'views_count' => 185,
                'wa_clicks_count' => 31,
                'is_trending' => false,
                'is_bestseller' => false,
                'stock' => 40,
            ],
            [
                'category_id' => $categories['blouse-atasan']->id,
                'name' => 'Monochrome Puff Sleeve Shirt White',
                'slug' => 'monochrome-puff-sleeve-shirt-white',
                'description' => 'Kemeja katun poplin putih bersih dengan detail lengan puff bervolume manis. Desain clean dan timeless yang wajib ada di capsule wardrobe wanita modern.',
                'price' => 185000,
                'discount_price' => 139000,
                'sizes' => 'S,M,L,XL',
                'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=800&auto=format&fit=crop&q=80',
                'rating' => 4.7,
                'reviews_count' => 19,
                'views_count' => 155,
                'wa_clicks_count' => 24,
                'is_trending' => false,
                'is_bestseller' => false,
                'stock' => 50,
            ],
            [
                'category_id' => $categories['hijab-aksesoris']->id,
                'name' => 'Luxe Brooch & Pashmina Cashmere Set',
                'slug' => 'luxe-brooch-and-pashmina-cashmere-set',
                'description' => 'Paket hemat pashmina cashmere super lembut ukuran 180x75 cm disertai bros mutiara zirkon anti-karat eksklusif berlogo Nisa Fashion.',
                'price' => 165000,
                'discount_price' => 125000,
                'sizes' => 'All Size',
                'image' => 'https://images.unsplash.com/photo-1508296695146-257a814070b4?w=800&auto=format&fit=crop&q=80',
                'rating' => 5.0,
                'reviews_count' => 44,
                'views_count' => 275,
                'wa_clicks_count' => 53,
                'is_trending' => false,
                'is_bestseller' => false,
                'stock' => 30,
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $prod) {
            $createdProducts[] = Product::updateOrCreate(['slug' => $prod['slug']], $prod);
        }

        // 4. Banner Promosi (1 Hero + 2 Promo)
        $bannersData = [
            [
                'title' => 'Fashion create good lifestyle',
                'subtitle' => 'Temukan pesona gaya wanita modern dengan kurasi busana butik eksklusif dari Nisa Fashion. Bahan premium, jahitan halus, dan potongan siluet yang dirancang khusus untuk kenyamanan dan kepercayaan diri Anda.',
                'badge_text' => 'TRENDY FASHION COLLECTIONS',
                'button_text' => 'Lihat Koleksi',
                'button_link' => '/katalog',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1200&auto=format&fit=crop&q=80',
                'type' => 'hero',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Koleksi Dress Pesta',
                'subtitle' => 'Tampil memukau di setiap momen perayaan dengan keanggunan siluet gaun pilihan Nisa.',
                'badge_text' => 'UP TO 50% OFF',
                'button_text' => 'Belanja Sekarang',
                'button_link' => '/katalog?kategori=dress',
                'image' => 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&auto=format&fit=crop&q=80',
                'type' => 'promo',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Outfit Wanita Modern',
                'subtitle' => 'Sentuhan smart-casual kasual dan busana kantor yang chic untuk menemani aktivitas padat Anda.',
                'badge_text' => 'UP TO 30% OFF',
                'button_text' => 'Jelajahi Outfit',
                'button_link' => '/katalog?kategori=blouse-atasan',
                'image' => 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=800&auto=format&fit=crop&q=80',
                'type' => 'promo',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($bannersData as $banner) {
            Banner::updateOrCreate(['title' => $banner['title']], $banner);
        }

        // 5. Testimoni Pelanggan Wanita (3 Testimoni)
        $testimonialsData = [
            [
                'name' => 'Anindya Putri',
                'role_or_city' => 'Career Woman, Jakarta Selatan',
                'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80',
                'content' => 'Koleksi dress dari Nisa Fashion benar-benar melebihi ekspektasi! Bahannya jatuh, adem, dan potongannya sangat pas di badan. Chat WhatsApp juga dibalas super cepat dan ramah sekali oleh Mbak Nisa.',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Dian Sastrawati',
                'role_or_city' => 'Content Creator & Ibu Muda, Bandung',
                'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&auto=format&fit=crop&q=80',
                'content' => 'Sudah langganan lebih dari 1 tahun di Nisa Fashion. Cardigan rajut dan kulot linennya sangat nyaman dipakai seharian untuk meeting maupun santai bareng keluarga. Worth every penny!',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Farah Fauziyah',
                'role_or_city' => 'Hijab Stylist, Surabaya',
                'photo' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=400&auto=format&fit=crop&q=80',
                'content' => 'Pashmina silk dan blouse pastelnya bikin look kelihatan clean dan mewah tanpa ribet. Pengiriman rapi, jahitan rapi sekelas butik mall ternama. Highly recommended!',
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonialsData as $testi) {
            Testimonial::updateOrCreate(['name' => $testi['name']], $testi);
        }

        // 6. Artikel Blog Tips Fashion Wanita (3 Artikel)
        $blogsData = [
            [
                'title' => '5 Tips Memilih Dress yang Tepat Sesuai Bentuk Tubuh Wanita',
                'slug' => '5-tips-memilih-dress-yang-tepat-sesuai-bentuk-tubuh-wanita',
                'category_name' => 'Style Guide',
                'excerpt' => 'Mengetahui siluet dress yang cocok dengan proporsi tubuh akan meningkatkan rasa percaya diri seketika di setiap momen.',
                'content' => "Memilih busana dress yang tepat bukan sekadar mengikuti tren terkini, melainkan memahami bagaimana potongan kain dapat menonjolkan kelebihan siluet tubuh Anda.\n\n1. Tubuh Jam Pasir (Hourglass)\nPilihlah wrap dress atau dress berpotongan pas pinggang (fit and flare). Potongan ini mempertegas lekuk alami tanpa terlihat berlebihan.\n\n2. Tubuh Pir (Pear Shape)\nFokuskan detail pada bagian atas, seperti aksen lengan puff atau kerah sabrina, serta pilih bawahan A-line yang flowy.\n\n3. Tubuh Persegi Panjang (Rectangle)\nCiptakan ilusi lekukan dengan memilih dress yang memiliki sabuk ikat pinggang atau aksen lipit (pleats).\n\n4. Tubuh Apel (Apple Shape)\nEmpire dress atau dress berpotongan lurus dengan leher V-neck akan memberi ilusi leher lebih jenjang dan tubuh proporsional.\n\nDi Nisa Fashion, setiap model dress dirancang dengan panduan ukuran presisi agar Anda selalu tampil percaya diri.",
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80',
                'author' => 'Nisa',
                'read_time' => '4 min read',
                'is_published' => true,
            ],
            [
                'title' => 'Padu Padan Warna Pastel untuk Tampil Fresh dan Elegan Sepanjang Hari',
                'slug' => 'padu-padan-warna-pastel-untuk-tampil-fresh-dan-elegan-sepanjang-hari',
                'category_name' => 'Fashion Tips',
                'excerpt' => 'Warna pastel sedang jadi favorit wanita modern. Simak rahasia memadukannya agar tampak manis, berkelas, dan tidak monoton.',
                'content' => "Warna-warna pastel seperti dusty pink, lilac, sage green, dan soft butter cream memberikan kesan menenangkan, anggun, dan awet muda.\n\n1. Aturan Monokromatik Bernuansa Lembut\nPadukan atasan lilac dengan bawahan lavender gelap untuk gradasi warna yang selaras dan artistik.\n\n2. Kombinasi Pastel dengan Warna Netral\nJika Anda baru memulai, pasangkan blouse pastel dengan bawahan putih bersih, beige, atau broken white agar tampilan tetap bersih dan profesional.\n\n3. Pilih Aksesoris Minimalis Bernuansa Emas\nAksesoris perhiasan berwarna gold atau bros mutiara kecil sangat pas dipadukan dengan busana pastel untuk menambahkan sentuhan kemewahan lembut.\n\nTemukan koleksi blouse pastel terbaru hanya di Nisa Fashion!",
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&auto=format&fit=crop&q=80',
                'author' => 'Nisa',
                'read_time' => '3 min read',
                'is_published' => true,
            ],
            [
                'title' => 'Tren Fashion Muslimah Modern: Minimalis, Nyaman, dan Tetap Syari',
                'slug' => 'tren-fashion-muslimah-modern-minimalis-nyaman-dan-tetap-syari',
                'category_name' => 'Modest Wear',
                'excerpt' => 'Gaya modest fashion masa kini mengedepankan bahan sejuk, potongan loose-fit yang chic, dan kemudahan dalam beraktivitas.',
                'content' => "Perkembangan modest wear di tanah air kini bergerak ke arah fungsional dan estetis. Pakaian tertutup tidak lagi identik dengan rasa gerah atau model yang kaku.\n\nKuncinya ada pada pemilihan material kain berserat alami seperti katun rayon, premium linen, dan silk voal. Potongan loose-fit outerwear dikombinasikan dengan celana kulot lebar memberikan kebebasan bergerak yang maksimal saat bekerja maupun berlibur.\n\nNisa Fashion selalu berkomitmen menghadirkan koleksi hijab dan pakaian muslimah yang sejuk, modis, dan menjaga kesantunan berbusana.",
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?w=800&auto=format&fit=crop&q=80',
                'author' => 'Nisa',
                'read_time' => '5 min read',
                'is_published' => true,
            ],
        ];

        foreach ($blogsData as $blog) {
            Blog::updateOrCreate(['slug' => $blog['slug']], $blog);
        }

        // 7. Seed beberapa sample WA Clicks untuk demo statistik admin
        $sampleClicks = [
            ['product_id' => $createdProducts[0]->id, 'customer_name' => 'Rina Amelia', 'selected_size' => 'M', 'quantity' => 1, 'notes' => 'Tanya ketersediaan warna lain'],
            ['product_id' => $createdProducts[2]->id, 'customer_name' => 'Dewi Safitri', 'selected_size' => 'L', 'quantity' => 2, 'notes' => 'Mau beli couple outer'],
            ['product_id' => $createdProducts[3]->id, 'customer_name' => 'Fitria Noor', 'selected_size' => 'S', 'quantity' => 1, 'notes' => 'Kirim ke Surabaya'],
            ['product_id' => $createdProducts[4]->id, 'customer_name' => 'Nabila Zahra', 'selected_size' => 'All Size', 'quantity' => 3, 'notes' => 'Beli grosir untuk seragam'],
        ];

        foreach ($sampleClicks as $click) {
            WaClick::create(array_merge($click, [
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            ]));
        }
    }
}
