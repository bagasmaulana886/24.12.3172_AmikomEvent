<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VercelDemoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed production/demo snapshot with categories, events, partners, and admin user.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@amikom.ac.id'],
            [
                'name' => 'Bagas Maulana',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        $categories = [
            ['id' => 1, 'name' => 'Seminar IT', 'slug' => 'seminar-it', 'events_count' => 0],
            ['id' => 2, 'name' => 'Entertainment', 'slug' => 'entertainment', 'events_count' => 0],
            ['id' => 3, 'name' => 'Olahraga & Kompetisi', 'slug' => 'olahraga-kompetisi', 'events_count' => 0],
            ['id' => 4, 'name' => 'ESPORT', 'slug' => 'esport', 'events_count' => 1],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->updateOrInsert(
                ['id' => $cat['id']],
                array_merge($cat, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $events = [
            [
                'id' => 2,
                'category_id' => 1,
                'title' => 'AI Summit & Expo 2026',
                'description' => 'Jelajahi tren terkini dalam bidang Artificial Intelligence dan Machine Learning bersama para ahli industri.',
                'date' => '2026-05-01 13:00:00',
                'location' => 'Ruang Cinema - Kampus Utama',
                'price' => 45000,
                'stock' => 150,
                'poster_path' => 'posters/event-2.jpg',
            ],
            [
                'id' => 3,
                'category_id' => 1,
                'title' => 'Web Development Masterclass',
                'description' => 'Pelajari teknik-teknik terbaru dalam pengembangan web dengan framework modern seperti Laravel dan React.',
                'date' => '2026-05-15 10:00:00',
                'location' => 'Lab Komputer Jl. Ring Road',
                'price' => 35000,
                'stock' => 80,
                'poster_path' => 'posters/event-3.jpg',
            ],
            [
                'id' => 4,
                'category_id' => 3,
                'title' => 'E-Sports Championship 2026',
                'description' => 'Turnamen gaming terbesar dengan berbagai kategori permainan. Hadiah total ratusan juta rupiah.',
                'date' => '2026-05-20 16:00:00',
                'location' => 'Gedung Olahraga - Amikom',
                'price' => 25000,
                'stock' => 200,
                'poster_path' => 'posters/event-4.jpg',
            ],
            [
                'id' => 5,
                'category_id' => 2,
                'title' => 'Stand-up Comedy Night',
                'description' => 'Malam yang penuh tawa dengan komikus-komikus terbaik Indonesia. Jangan lewatkan kesempatan ini!',
                'date' => '2026-05-25 20:30:00',
                'location' => 'Aula Serbaguna - Downtown',
                'price' => 75000,
                'stock' => 120,
                'poster_path' => 'posters/event-5.jpg',
            ],
            [
                'id' => 6,
                'category_id' => 1,
                'title' => 'UI/UX Design Workshop',
                'description' => 'Workshop intensif tentang prinsip-prinsip desain user interface dan user experience yang baik.',
                'date' => '2026-06-05 14:00:00',
                'location' => 'Studio Desain - Gedung Kreatif',
                'price' => 40000,
                'stock' => 60,
                'poster_path' => 'posters/event-6.jpg',
            ],
            [
                'id' => 7,
                'category_id' => 3,
                'title' => 'Futsal Tournament Pro',
                'description' => 'Turnamen futsal antar kampus dengan standar internasional. Peserta akan berkompetisi untuk gelar juara.',
                'date' => '2026-06-10 17:00:00',
                'location' => 'Lapangan Futsal Modern - Sports Center',
                'price' => 15000,
                'stock' => 250,
                'poster_path' => 'posters/event-7.jpg',
            ],
            [
                'id' => 15,
                'category_id' => 3,
                'title' => 'Run',
                'description' => '5k RUN MALIOBORO',
                'date' => '2026-07-09 13:32:00',
                'location' => 'TUGU JOGJA',
                'price' => 250000,
                'stock' => 30,
                'poster_path' => 'posters/BFgztt8WQHI2GauXcQVvtjLSyss4QafEqAMTznyY.webp',
            ],
            [
                'id' => 16,
                'category_id' => 3,
                'title' => 'TIMNAS U-23',
                'description' => 'Timnas Indonesia segala kelompok usia akan memasuki Tahun Baru 2026 dengan sejumlah agenda menantang. Meski gagal ikut Piala Dunia 2026, Garuda akan memiliki banyak laga bergengsi sejak FIFA Matchday Maret hingga November.',
                'date' => '2026-09-09 10:08:00',
                'location' => 'Gelora Bung Karno',
                'price' => 500000,
                'stock' => 997,
                'poster_path' => 'posters/gjAwPzUUEGorpC0oRlbrlDZOtVqPKfO4ddUqsUcB.jpg',
            ],
            [
                'id' => 17,
                'category_id' => 2,
                'title' => 'Nusantara Creative & Food Festival 2026',
                'description' => 'Rayakan kekayaan kuliner tradisional dan kreativitas lokal dalam satu tempat! Nusantara Creative & Food Festival menghadirkan puluhan tenant makanan khas daerah, workshop seni ramah lingkungan, serta panggung musik komunitas. Cocok untuk berakhir pekan bersama teman dan keluarga. Yuk, support produk lokal!',
                'date' => '2026-07-31 10:34:00',
                'location' => 'Exhibition Hall lt. 2, Gedung Graha Kreatif, Jakarta Pusat',
                'price' => 35000,
                'stock' => 496,
                'poster_path' => 'posters/eSJummC3EBnGhDbrsp00wiJSKTk8biwISErSIGB2.jpg',
            ],
        ];

        foreach ($events as $event) {
            DB::table('events')->updateOrInsert(
                ['id' => $event['id']],
                array_merge($event, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $partners = [
            ['id' => 1, 'name' => 'Weber, Botsford and Kling', 'logo_url' => 'https://placehold.co/200x200?text=Partner+1'],
            ['id' => 2, 'name' => 'Haag, Cronin and Hirthe', 'logo_url' => 'https://placehold.co/200x200?text=Partner+2'],
            ['id' => 3, 'name' => 'Predovic, Lang and Kuvalis', 'logo_url' => 'https://placehold.co/200x200?text=Partner+3'],
            ['id' => 4, 'name' => 'Torphy, Kris and Schuppe', 'logo_url' => 'https://placehold.co/200x200?text=Partner+4'],
            ['id' => 5, 'name' => 'Goyette-Jast', 'logo_url' => 'https://placehold.co/200x200?text=Partner+5'],
        ];

        foreach ($partners as $partner) {
            DB::table('partners')->updateOrInsert(
                ['id' => $partner['id']],
                array_merge($partner, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
