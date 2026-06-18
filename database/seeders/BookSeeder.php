<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $data = [
            // ===== NOVEL =====
            ['cat' => 'novel', 'title' => 'Azgara', 'author' => '-', 'price' => 48000,  'desc' => 'Novel tentang perjalanan batin, luka masa lalu, dan pencarian jati diri.', 'rating' => 4.8, 'rc' => 980, 'sold' => 1200, 'search' => 2100],
            ['cat' => 'novel', 'title' => 'Canva Design', 'author' => '-', 'price' => 55000,  'desc' => 'Panduan praktis desain kreatif menggunakan Canva untuk pemula hingga kreator.', 'rating' => 4.6, 'rc' => 740, 'sold' => 860, 'search' => 1900],
            ['cat' => 'novel', 'title' => '0 MDPL', 'author' => 'Nurwina Sari', 'price' => 60000,  'desc' => 'Kisah pendakian gunung yang penuh makna tentang persahabatan dan kehidupan.', 'rating' => 4.7, 'rc' => 820, 'sold' => 910, 'search' => 1750],
            ['cat' => 'novel', 'title' => 'Alden dan Zea', 'author' => 'Aisha Kareena Alya', 'price' => 48000,  'desc' => 'Novel romansa remaja tentang pertemuan sederhana yang mengubah segalanya.', 'rating' => 4.5, 'rc' => 690, 'sold' => 800, 'search' => 1650],
            ['cat' => 'novel', 'title' => 'Ayahku Bukan Pembohong', 'author' => 'Tere Liye', 'price' => 55000,  'desc' => 'Novel keluarga yang menyentuh tentang kejujuran, cinta, dan pengorbanan.', 'rating' => 4.9, 'rc' => 1540, 'sold' => 2100, 'search' => 3200],
            ['cat' => 'novel', 'title' => 'Badan Intelijen Sekolah', 'author' => '-', 'price' => 60000,  'desc' => 'Petualangan seru siswa-siswi dengan misi rahasia penuh strategi dan teka-teki.', 'rating' => 4.6, 'rc' => 880, 'sold' => 1030, 'search' => 1850],
            ['cat' => 'novel', 'title' => 'Bandung', 'author' => '-', 'price' => 48000,  'desc' => 'Kisah cinta dan kenangan yang tumbuh di balik sudut-sudut Kota Bandung.', 'rating' => 4.4, 'rc' => 610, 'sold' => 740, 'search' => 1500],
            ['cat' => 'novel', 'title' => 'Crush', 'author' => '-', 'price' => 55000,  'desc' => 'Cerita ringan tentang rasa suka, rindu, dan keberanian mengungkapkan perasaan.', 'rating' => 4.3, 'rc' => 530, 'sold' => 680, 'search' => 1400],
            ['cat' => 'novel', 'title' => 'Detektif Muda Arva', 'author' => '-', 'price' => 60000,  'desc' => 'Novel misteri remaja tentang kecerdikan Arva dalam memecahkan kasus.', 'rating' => 4.7, 'rc' => 915, 'sold' => 1080, 'search' => 1950],
            ['cat' => 'novel', 'title' => 'Fugitive', 'author' => '-', 'price' => 48000,  'desc' => 'Cerita menegangkan tentang pelarian, rahasia, dan harapan terakhir.', 'rating' => 4.6, 'rc' => 860, 'sold' => 990, 'search' => 1800],
            ['cat' => 'novel', 'title' => 'Goodbye Dariel', 'author' => '-', 'price' => 55000,  'desc' => 'Novel drama tentang perpisahan, penyesalan, dan kesempatan kedua.', 'rating' => 4.5, 'rc' => 740, 'sold' => 880, 'search' => 1700],
            ['cat' => 'novel', 'title' => 'Hujan', 'author' => '-', 'price' => 60000,  'desc' => 'Kisah romantis dan reflektif tentang cinta, hujan, dan kenangan.', 'rating' => 4.8, 'rc' => 1320, 'sold' => 1600, 'search' => 2600],
            ['cat' => 'novel', 'title' => 'Ingin Menyerah', 'author' => '-', 'price' => 48000,  'desc' => 'Novel motivatif untuk menguatkan pembaca di titik terendah kehidupan.', 'rating' => 4.7, 'rc' => 990, 'sold' => 1250, 'search' => 2300],
            ['cat' => 'novel', 'title' => 'Kamu Tak Harus Sempurna', 'author' => '-', 'price' => 55000,  'desc' => 'Buku reflektif tentang berdamai dengan diri sendiri dan ketidaksempurnaan.', 'rating' => 4.8, 'rc' => 1480, 'sold' => 1900, 'search' => 3100],
            ['cat' => 'novel', 'title' => 'Karzey', 'author' => '-', 'price' => 60000,  'desc' => 'Novel fantasi petualangan tentang keberanian dan takdir.', 'rating' => 4.6, 'rc' => 790, 'sold' => 900, 'search' => 1600],
            ['cat' => 'novel', 'title' => 'Kota Mimpi', 'author' => '-', 'price' => 48000,  'desc' => 'Cerita tentang mimpi, harapan, dan perjuangan meraih masa depan.', 'rating' => 4.5, 'rc' => 720, 'sold' => 850, 'search' => 1550],
            ['cat' => 'novel', 'title' => 'Langit Senja', 'author' => '-', 'price' => 55000,  'desc' => 'Romansa puitis tentang cinta, kehilangan, dan senja yang bermakna.', 'rating' => 4.6, 'rc' => 800, 'sold' => 930, 'search' => 1700],
            ['cat' => 'novel', 'title' => 'Love from Mecca to Madina', 'author' => '-', 'price' => 60000,  'desc' => 'Novel religi romantis tentang cinta dan perjalanan iman.', 'rating' => 4.7, 'rc' => 890, 'sold' => 1050, 'search' => 1850],
            ['cat' => 'novel', 'title' => 'Prince', 'author' => '-', 'price' => 48000,  'desc' => 'Kisah remaja tentang persahabatan, mimpi, dan jati diri.', 'rating' => 4.4, 'rc' => 650, 'sold' => 780, 'search' => 1450],
            ['cat' => 'novel', 'title' => 'Rain', 'author' => '-', 'price' => 55000,  'desc' => 'Cerita cinta sederhana yang tumbuh di balik hujan.', 'rating' => 4.5, 'rc' => 710, 'sold' => 840, 'search' => 1580],
            ['cat' => 'novel', 'title' => 'Rajendra', 'author' => '-', 'price' => 60000,  'desc' => 'Novel epik tentang keberanian, kehormatan, dan perjuangan hidup.', 'rating' => 4.7, 'rc' => 860, 'sold' => 980, 'search' => 1750],
            ['cat' => 'novel', 'title' => 'Rumah Alie', 'author' => '-', 'price' => 48000,  'desc' => 'Kisah keluarga dan luka masa kecil yang perlahan sembuh.', 'rating' => 4.8, 'rc' => 1020, 'sold' => 1350, 'search' => 2400],
            ['cat' => 'novel', 'title' => 'Rumah Tanpa Jendela', 'author' => '-', 'price' => 55000,  'desc' => 'Novel sosial tentang keterbatasan, harapan, dan mimpi.', 'rating' => 4.6, 'rc' => 770, 'sold' => 900, 'search' => 1650],
            ['cat' => 'novel', 'title' => 'Seporsi Mie Ayam Sebelum Mati', 'author' => '-', 'price' => 60000,  'desc' => 'Cerita unik dan reflektif tentang hidup, kematian, dan makna sederhana.', 'rating' => 4.7, 'rc' => 940, 'sold' => 1100, 'search' => 2000],
            ['cat' => 'novel', 'title' => 'Si Anak Kuat', 'author' => '-', 'price' => 48000,  'desc' => 'Kisah inspiratif tentang keteguhan hati dan perjuangan hidup.', 'rating' => 4.8, 'rc' => 1100, 'sold' => 1450, 'search' => 2550],
            ['cat' => 'novel', 'title' => 'Tanpa Insecure', 'author' => '-', 'price' => 55000,  'desc' => 'Buku motivasi untuk membangun rasa percaya diri dan penerimaan diri.', 'rating' => 4.6, 'rc' => 830, 'sold' => 970, 'search' => 1750],
            ['cat' => 'novel', 'title' => 'Tentang Luka', 'author' => '-', 'price' => 60000,  'desc' => 'Novel mendalam tentang luka batin, penyembuhan, dan penerimaan.', 'rating' => 4.7, 'rc' => 1040, 'sold' => 1300, 'search' => 2450],

            // ===== PENDIDIKAN =====
            ['cat' => 'pendidikan', 'title' => 'Berpikir dan Bertindak', 'author' => '-', 'price' => 42000,  'desc' => 'Buku pengembangan pola pikir kritis dan pengambilan keputusan yang bijaksana.', 'rating' => 4.4, 'rc' => 520, 'sold' => 640, 'search' => 980],
            ['cat' => 'pendidikan', 'title' => 'Isi Kepala Einstein', 'author' => '-', 'price' => 45000,  'desc' => 'Mengulas cara berpikir jenius Albert Einstein secara sederhana dan aplikatif.', 'rating' => 4.5, 'rc' => 610, 'sold' => 720, 'search' => 1200],
            ['cat' => 'pendidikan', 'title' => 'Filsafat Hukum', 'author' => '-', 'price' => 42000,  'desc' => 'Buku dasar untuk memahami filsafat hukum dan konsep keadilan.', 'rating' => 4.4, 'rc' => 530, 'sold' => 650, 'search' => 1000],
            ['cat' => 'pendidikan', 'title' => 'Guru Sebagai Seniman', 'author' => '-', 'price' => 45000,  'desc' => 'Pandangan inspiratif tentang peran guru sebagai pendidik kreatif.', 'rating' => 4.5, 'rc' => 620, 'sold' => 730, 'search' => 1220],
            ['cat' => 'pendidikan', 'title' => 'Logical Fallacies', 'author' => '-', 'price' => 42000,  'desc' => 'Panduan mengenali kesalahan logika dalam berpikir dan berargumen.', 'rating' => 4.4, 'rc' => 540, 'sold' => 660, 'search' => 1020],
            ['cat' => 'pendidikan', 'title' => 'Manajemen Mutu Pendidikan', 'author' => '-', 'price' => 45000,  'desc' => 'Buku manajemen untuk meningkatkan kualitas lembaga pendidikan.', 'rating' => 4.5, 'rc' => 630, 'sold' => 750, 'search' => 1250],
            ['cat' => 'pendidikan', 'title' => 'Metodologi Penelitian Pendidikan', 'author' => '-', 'price' => 42000,  'desc' => 'Panduan metodologi penelitian pendidikan bagi mahasiswa dan pendidik.', 'rating' => 4.4, 'rc' => 560, 'sold' => 680, 'search' => 1050],
            ['cat' => 'pendidikan', 'title' => 'Nalar Kritis Pendidikan', 'author' => '-', 'price' => 45000,  'desc' => 'Buku untuk melatih kemampuan berpikir kritis dalam dunia pendidikan.', 'rating' => 4.5, 'rc' => 640, 'sold' => 770, 'search' => 1280],
            ['cat' => 'pendidikan', 'title' => 'Pendidikan di Era Digital', 'author' => '-', 'price' => 42000,  'desc' => 'Membahas tantangan dan peluang pendidikan di era teknologi digital.', 'rating' => 4.4, 'rc' => 570, 'sold' => 690, 'search' => 1080],
            ['cat' => 'pendidikan', 'title' => 'Pendidikan Karakter', 'author' => '-', 'price' => 45000,  'desc' => 'Buku tentang pembentukan karakter peserta didik di lingkungan sekolah.', 'rating' => 4.5, 'rc' => 650, 'sold' => 780, 'search' => 1300],
            ['cat' => 'pendidikan', 'title' => 'Pendidikan Kewarganegaraan', 'author' => '-', 'price' => 42000,  'desc' => 'Materi pendidikan kewarganegaraan untuk membangun sikap nasionalisme.', 'rating' => 4.4, 'rc' => 580, 'sold' => 700, 'search' => 1100],
            ['cat' => 'pendidikan', 'title' => 'Psikologi Pendidikan (Teori & Praktik)', 'author' => '-', 'price' => 45000,  'desc' => 'Membahas teori psikologi pendidikan dan penerapannya di kelas.', 'rating' => 4.5, 'rc' => 660, 'sold' => 800, 'search' => 1350],
            ['cat' => 'pendidikan', 'title' => 'Psikologi Pendidikan', 'author' => '-', 'price' => 42000,  'desc' => 'Dasar-dasar psikologi pendidikan untuk pendidik dan mahasiswa.', 'rating' => 4.4, 'rc' => 590, 'sold' => 710, 'search' => 1120],
            ['cat' => 'pendidikan', 'title' => 'Sejarah Nusantara', 'author' => '-', 'price' => 45000,  'desc' => 'Mengulas perjalanan sejarah Nusantara secara ringkas dan sistematis.', 'rating' => 4.5, 'rc' => 670, 'sold' => 820, 'search' => 1380],
            ['cat' => 'pendidikan', 'title' => 'Sekolah dan Masyarakat', 'author' => '-', 'price' => 45000,  'desc' => 'Membahas hubungan antara institusi sekolah dan lingkungan masyarakat.', 'rating' => 4.5, 'rc' => 690, 'sold' => 840, 'search' => 1400],

            // ===== KAMUS =====
            ['cat' => 'kamus', 'title' => 'Al-Munawwir: Kamus Arab-Indonesia Lengkap', 'author' => 'A.W. Munawwir', 'price' => 70000,  'desc' => 'Kamus Arab-Indonesia klasik yang lengkap dan terpercaya untuk pelajar hingga akademisi.', 'rating' => 4.9, 'rc' => 3250, 'sold' => 5100, 'search' => 8350],
            ['cat' => 'kamus', 'title' => 'Kamus Arab–Indonesia–Inggris', 'author' => '-', 'price' => 75000,  'desc' => 'Kamus tiga bahasa praktis untuk kebutuhan belajar dan penerjemahan.', 'rating' => 4.8, 'rc' => 2890, 'sold' => 4680, 'search' => 7720],
            ['cat' => 'kamus', 'title' => 'Best Kamus Bahasa Jerman', 'author' => '-', 'price' => 65000,  'desc' => 'Kamus bahasa Jerman ringkas dan mudah dipahami untuk pemula.', 'rating' => 4.6, 'rc' => 1950, 'sold' => 3950, 'search' => 6180],
            ['cat' => 'kamus', 'title' => 'Kamus Inggris–Indonesia & Indonesia–Inggris', 'author' => 'John M. Echols', 'price' => 70000,  'desc' => 'Kamus dua arah yang praktis untuk belajar dan komunikasi sehari-hari.', 'rating' => 4.9, 'rc' => 3180, 'sold' => 5050, 'search' => 8250],
            ['cat' => 'kamus', 'title' => 'Kamus 3 Bahasa Populer', 'author' => '-', 'price' => 75000,  'desc' => 'Kamus tiga bahasa pilihan untuk menunjang aktivitas belajar.', 'rating' => 4.8, 'rc' => 2760, 'sold' => 4520, 'search' => 7480],
            ['cat' => 'kamus', 'title' => 'Kamus Lengkap 950 M', 'author' => '-', 'price' => 65000,  'desc' => 'Kamus lengkap dengan kosakata populer untuk kebutuhan sehari-hari.', 'rating' => 4.6, 'rc' => 1880, 'sold' => 3820, 'search' => 6050],
            ['cat' => 'kamus', 'title' => 'Kamus Bahasa Arab Praktis', 'author' => 'Muhammad Yunus', 'price' => 70000,  'desc' => 'Kamus Arab praktis untuk pelajar dan santri.', 'rating' => 4.9, 'rc' => 3320, 'sold' => 5200, 'search' => 8420],
            ['cat' => 'kamus', 'title' => 'Kamus Bahasa Inggris Modern', 'author' => '-', 'price' => 75000,  'desc' => 'Kamus Inggris modern dengan kosakata terkini.', 'rating' => 4.8, 'rc' => 2950, 'sold' => 4720, 'search' => 7800],
            ['cat' => 'kamus', 'title' => 'Kamus untuk Pelajar', 'author' => '-', 'price' => 65000,  'desc' => 'Kamus sederhana yang dirancang khusus untuk pelajar.', 'rating' => 4.6, 'rc' => 1850, 'sold' => 3780, 'search' => 5980],
            ['cat' => 'kamus', 'title' => 'Kamus Kelompok Kita Bahasa Jerman', 'author' => '-', 'price' => 70000,  'desc' => 'Kamus bahasa Jerman yang disusun sistematis dan mudah dipelajari.', 'rating' => 4.9, 'rc' => 3270, 'sold' => 5150, 'search' => 8300],
            ['cat' => 'kamus', 'title' => 'Kamus Bahasa Korea', 'author' => '-', 'price' => 75000,  'desc' => 'Kamus bahasa Korea untuk pemula hingga menengah.', 'rating' => 4.8, 'rc' => 2850, 'sold' => 4600, 'search' => 7650],
            ['cat' => 'kamus', 'title' => 'Kamus Lengkap Inggris–Indonesia', 'author' => '-', 'price' => 65000,  'desc' => 'Kamus Inggris-Indonesia lengkap untuk belajar dan kerja.', 'rating' => 4.6, 'rc' => 1920, 'sold' => 3880, 'search' => 6120],
            ['cat' => 'kamus', 'title' => 'Lengkap 950M: Kamus Serbaguna', 'author' => 'Andre Wicaksono', 'price' => 70000,  'desc' => 'Kamus serbaguna dengan kosakata lengkap.', 'rating' => 4.9, 'rc' => 3340, 'sold' => 5280, 'search' => 8500],
            ['cat' => 'kamus', 'title' => 'Lengkap 3 Bahasa', 'author' => '-', 'price' => 75000,  'desc' => 'Kamus tiga bahasa lengkap untuk kebutuhan belajar.', 'rating' => 4.8, 'rc' => 2920, 'sold' => 4700, 'search' => 7750],
            ['cat' => 'kamus', 'title' => 'Lengkap Bahasa Jepang', 'author' => '-', 'price' => 65000,  'desc' => 'Kamus bahasa Jepang lengkap dan mudah dipahami.', 'rating' => 4.6, 'rc' => 1870, 'sold' => 3800, 'search' => 6000],
            ['cat' => 'kamus', 'title' => 'Lengkap Bahasa Jerman', 'author' => '-', 'price' => 70000,  'desc' => 'Kamus bahasa Jerman lengkap untuk belajar formal.', 'rating' => 4.9, 'rc' => 3290, 'sold' => 5180, 'search' => 8380],
            ['cat' => 'kamus', 'title' => 'Lengkap Bahasa Korea', 'author' => '-', 'price' => 75000, 'cover' => 'Lengkap_Bhs_Korea.jpg', 'desc' => 'Kamus bahasa Korea lengkap untuk pelajar dan penggemar K-culture.', 'rating' => 4.8, 'rc' => 2880, 'sold' => 4650, 'search' => 7700],
            ['cat' => 'kamus', 'title' => 'Mahir Bahasa Korea', 'author' => '-', 'price' => 65000, 'cover' => 'Mahir_Bhs_Korea.jpg', 'desc' => 'Kamus praktis untuk mempercepat penguasaan bahasa Korea.', 'rating' => 4.6, 'rc' => 1980, 'sold' => 3920, 'search' => 6200],
        ];

        // Tentukan section: top 5 by rating / sold / searched
        $byRating = collect($data)->sortByDesc('rating')->take(5)->pluck('title')->toArray();
        $bySold   = collect($data)->sortByDesc('sold')->take(5)->pluck('title')->toArray();
        $bySearch = collect($data)->sortByDesc('search')->take(5)->pluck('title')->toArray();

        $rows = [];
        foreach ($data as $item) {
            $section = 'umum';
            if (in_array($item['title'], $bySearch)) {
                $section = 'populer';
            } elseif (in_array($item['title'], $bySold)) {
                $section = 'best_seller';
            } elseif (in_array($item['title'], $byRating)) {
                $section = 'rekomendasi';
            }

            $rows[] = [
                'category_id'    => $categories[$item['cat']],
                'title'          => $item['title'],
                'author'         => $item['author'],
                'description'    => $item['desc'],
                'price'          => $item['price'],
                'cover'          => 'https://placehold.co/300x400/1a4a8a/ffffff?text=' . urlencode($item['title']),
                'rating'         => $item['rating'],
                'rating_count'   => $item['rc'],
                'sold_count'     => $item['sold'],
                'searched_count' => $item['search'],
                'section'        => $section,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        foreach (array_chunk($rows, 20) as $chunk) {
            DB::table('books')->insert($chunk);
        }
    }
}