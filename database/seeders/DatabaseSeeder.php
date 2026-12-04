<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@berita.test'],
            [
                'name' => 'Redaktur Utama',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_approved' => true,
            ]
        );

        // 2. Data Kategori
        $categories = [
            ['name' => 'Teknologi', 'description' => 'Berita terkini seputar inovasi digital, AI, dan perangkat lunak.'],
            ['name' => 'Nasional', 'description' => 'Informasi kebijakan publik, pemerintahan, dan peristiwa dalam negeri.'],
            ['name' => 'Ekonomi', 'description' => 'Perkembangan bisnis, UMKM, pasar modal, dan ekonomi kreatif.'],
            ['name' => 'Olahraga', 'description' => 'Kabar pertandingan sepak bola, bulu tangkis, dan ajang olahraga nasional.'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }

        // 3. Data Penulis
        $author1 = Author::updateOrCreate(
            ['email' => 'rizky.pratama@berita.test'],
            [
                'name' => 'Rizky Pratama',
                'specialization' => 'Jurnalis Teknologi & Sains',
                'bio' => 'Penulis lepas yang fokus meliput perkembangan ekosistem startup dan kecerdasan buatan di Indonesia.',
            ]
        );

        $author2 = Author::updateOrCreate(
            ['email' => 'nadia.putri@berita.test'],
            [
                'name' => 'Nadia Putri',
                'specialization' => 'Editor Ekonomi & Nasional',
                'bio' => 'Jurnalis ekonomi dan kebijakan publik dengan pengalaman 5 tahun di media daring.',
            ]
        );

        // 4. Data Artikel
        $article1 = Article::updateOrCreate(
            ['slug' => 'perkembangan-ai-generatif-di-sektor-pendidikan-indonesia'],
            [
                'category_id' => $catModels[0]->id,
                'author_id' => $author1->id,
                'title' => 'Perkembangan AI Generatif di Sektor Pendidikan Indonesia',
                'excerpt' => 'Pemanfaatan kecerdasan buatan mulai diintegrasikan sebagai asisten pembelajaran di berbagai perguruan tinggi.',
                'content' => "Pemanfaatan teknologi kecerdasan buatan (AI) generatif semakin meluas di lingkungan akademik Indonesia. Berbagai perguruan tinggi kini menyusun pedoman etika agar mahasiswa dapat memanfaatkan teknologi ini untuk mempercepat riset dan pemahaman konsep pemrograman tanpa mengurangi orisinalitas karya.\n\nPara pengamat pendidikan menilai bahwa literasi digital dan kemampuan memverifikasi informasi menjadi kompetensi utama yang harus dikuasai generasi muda di era transformasi digital.",
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ]
        );

        $article2 = Article::updateOrCreate(
            ['slug' => 'digitalisasi-umkm-dorong-pertumbuhan-ekonomi-daerah'],
            [
                'category_id' => $catModels[2]->id,
                'author_id' => $author2->id,
                'title' => 'Digitalisasi UMKM Dorong Pertumbuhan Ekonomi Daerah',
                'excerpt' => 'Pelaku usaha mikro di Jawa Barat mencatat kenaikan transaksi setelah mengadopsi sistem pembayaran digital.',
                'content' => "Transformasi digital pada sektor Usaha Mikro, Kecil, dan Menengah (UMKM) terbukti mampu memperluas jangkauan pasar hingga ke luar daerah. Penggunaan sistem pencatatan keuangan berbasis web dan pembayaran non-tunai memudahkan pelaku usaha mengelola arus kas.\n\nPemerintah daerah bersama komunitas pengembang teknologi terus mengadakan pendampingan pembuatan katalog daring bagi pelaku UMKM lokal.",
                'status' => 'published',
                'published_at' => now()->subDay(),
            ]
        );

        // 5. Data Komentar
        Comment::updateOrCreate(
            ['article_id' => $article1->id, 'reader_email' => 'budi@mahasiswa.ac.id'],
            [
                'reader_name' => 'Budi Santoso',
                'body' => 'Artikel yang sangat relevan! AI memang sangat membantu jika digunakan untuk memahami logika kode.',
                'is_approved' => true,
            ]
        );

        Comment::updateOrCreate(
            ['article_id' => $article2->id, 'reader_email' => 'siti@umkmbandung.id'],
            [
                'reader_name' => 'Siti Aminah',
                'body' => 'Setuju, pencatatan berbasis web jauh lebih rapi dibandingkan buku manual.',
                'is_approved' => true,
            ]
        );
    }
}
