<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        // DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // DB::table('users')->truncate();
        // DB::table('password_reset_tokens')->truncate();
        // DB::table('sessions')->truncate();
        // DB::table('cache')->truncate();
        // DB::table('cache_locks')->truncate();
        // DB::table('jobs')->truncate();
        // DB::table('job_batches')->truncate();
        // DB::table('failed_jobs')->truncate();
        // DB::table('niche_account')->truncate();
        // DB::table('leaders')->truncate();
        // DB::table('teams')->truncate();
        // DB::table('content_category')->truncate();
        // DB::table('tasks')->truncate();
        // DB::table('content')->truncate();
        // DB::table('files_media')->truncate();
        // DB::table('content_media')->truncate();
        // DB::table('schedule')->truncate();
        // DB::table('reminders')->truncate();
        // DB::table('ai_generations')->truncate();
        // DB::table('task_content')->truncate();

        // DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // // ========== USERS ==========
        // $users = [];
        // $userIds = [];
        
        // $userData = [
        //     ['name' => 'Admin Utama', 'email' => 'example.com', 'role' => 'admin'],
        //     ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'role' => 'leader'],
        //     ['name' => 'Sari Indah', 'email' => 'sari@example.com', 'role' => 'leader'],
        //     ['name' => 'Rizki Pratama', 'email' => 'rizki@example.com', 'role' => 'leader'],
        //     ['name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'role' => 'leader'],
        //     ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@example.com', 'role' => 'team'],
        //     ['name' => 'Maya Sari', 'email' => 'maya@example.com', 'role' => 'team'],
        //     ['name' => 'Joko Widodo', 'email' => 'joko@example.com', 'role' => 'team'],
        //     ['name' => 'Linda Permata', 'email' => 'linda@example.com', 'role' => 'team'],
        //     ['name' => 'Rudi Hartono', 'email' => 'rudi@example.com', 'role' => 'team'],
        //     ['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'role' => 'team'],
        //     ['name' => 'Fajar Setiawan', 'email' => 'fajar@example.com', 'role' => 'team'],
        //     ['name' => 'Ani Rahayu', 'email' => 'ani@example.com', 'role' => 'team'],
        //     ['name' => 'Eko Prasetyo', 'email' => 'eko@example.com', 'role' => 'team'],
        //     ['name' => 'Mira Handayani', 'email' => 'mira@example.com', 'role' => 'team'],
        // ];
        
        // foreach ($userData as $user) {
        //     $userId = DB::table('users')->insertGetId([
        //         'name' => $user['name'],
        //         'email' => $user['email'],
        //         'password' => Hash::make('password123'),
        //         'google_id' => rand(0, 1) ? Str::random(21) : null,
        //         'role' => $user['role'],
        //         'photo_profile' => 'profiles/' . Str::slug($user['name']) . '.jpg',
        //         'email_verified_at' => now(),
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $userIds[] = $userId;
        // }

        // // ========== PASSWORD RESET TOKENS ==========
        // DB::table('password_reset_tokens')->insert([
        //     [
        //         'email' => 'budi@example.com',
        //         'token' => Str::random(64),
        //         'created_at' => now()->subHours(2),
        //     ],
        //     [
        //         'email' => 'sari@example.com',
        //         'token' => Str::random(64),
        //         'created_at' => now()->subHours(5),
        //     ]
        // ]);

        // // ========== SESSIONS ==========
        // for ($i = 0; $i < 8; $i++) {
        //     DB::table('sessions')->insert([
        //         'id' => Str::random(40),
        //         'user_id' => $userIds[array_rand($userIds)],
        //         'ip_address' => '192.168.1.' . rand(1, 100),
        //         'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        //         'payload' => 'session_payload_data',
        //         'last_activity' => time() - rand(0, 3600),
        //     ]);
        // }

        // // ========== CACHE ==========
        // DB::table('cache')->insert([
        //     [
        //         'key' => 'featured_content',
        //         'value' => 'serialized_featured_content_data',
        //         'expiration' => time() + 3600,
        //     ],
        //     [
        //         'key' => 'popular_hashtags',
        //         'value' => 'serialized_hashtags_data',
        //         'expiration' => time() + 1800,
        //     ]
        // ]);

        // // ========== CACHE LOCKS ==========
        // DB::table('cache_locks')->insert([
        //     [
        //         'key' => 'content_processing',
        //         'owner' => 'worker_1',
        //         'expiration' => time() + 300,
        //     ]
        // ]);

        // // ========== JOBS ==========
        // for ($i = 1; $i <= 10; $i++) {
        //     DB::table('jobs')->insert([
        //         'queue' => 'default',
        //         'payload' => json_encode(['job' => 'App\Jobs\ProcessContent', 'data' => ['content_id' => $i]]),
        //         'attempts' => 0,
        //         'reserved_at' => null,
        //         'available_at' => time() + ($i * 60),
        //         'created_at' => time(),
        //     ]);
        // }

        // // ========== JOB BATCHES ==========
        // DB::table('job_batches')->insert([
        //     'id' => Str::uuid(),
        //     'name' => 'Process Content Batch 1',
        //     'total_jobs' => 10,
        //     'pending_jobs' => 2,
        //     'failed_jobs' => 0,
        //     'failed_job_ids' => '[]',
        //     'options' => null,
        //     'cancelled_at' => null,
        //     'created_at' => time(),
        //     'finished_at' => null,
        // ]);

        // // ========== FAILED JOBS ==========
        // DB::table('failed_jobs')->insert([
        //     [
        //         'uuid' => Str::uuid(),
        //         'connection' => 'database',
        //         'queue' => 'default',
        //         'payload' => json_encode(['job' => 'App\Jobs\ProcessVideo', 'data' => ['video_id' => 5]]),
        //         'exception' => 'Video processing timeout',
        //         'failed_at' => now()->subDay(),
        //     ]
        // ]);

        // ========== USERS ==========
        $users = [];
        $userIds = [];
        
        // Default Admin User - Skip if already exists
        $existingAdmin = DB::table('users')->where('email', 'admin@kontenku.com')->first();
        if (!$existingAdmin) {
            $adminUserId = DB::table('users')->insertGetId([
                'name' => 'Administrator',
                'email' => 'admin@kontenku.com',
                'password' => Hash::make('Admin123!'),
                'google_id' => null,
                'role' => 'admin',
                'photo_profile' => 'profiles/admin.jpg',
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $userIds[] = $adminUserId;
        } else {
            $userIds[] = $existingAdmin->id;
        }
        
        // Sample Leaders
        $leaderData = [
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'whatsapp' => '+6281234567891'],
            ['name' => 'Sari Indah', 'email' => 'sari@example.com', 'whatsapp' => '+6281234567892'],
            ['name' => 'Rizki Pratama', 'email' => 'rizki@example.com', 'whatsapp' => '+6281234567893'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'whatsapp' => '+6281234567894'],
        ];
        
        foreach ($leaderData as $user) {
            $userId = DB::table('users')->insertGetId([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make('password123'),
                'google_id' => Str::random(21),
                'role' => 'leader',
                'photo_profile' => 'profiles/' . Str::slug($user['name']) . '.jpg',
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $userIds[] = $userId;
        }

        // Sample Team Members
        $teamData = [
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@example.com', 'whatsapp' => '+6281234567895'],
            ['name' => 'Maya Sari', 'email' => 'maya@example.com', 'whatsapp' => '+6281234567896'],
            ['name' => 'Joko Widodo', 'email' => 'joko@example.com', 'whatsapp' => '+6281234567897'],
            ['name' => 'Linda Permata', 'email' => 'linda@example.com', 'whatsapp' => '+6281234567898'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi@example.com', 'whatsapp' => '+6281234567899'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'whatsapp' => '+6281234567900'],
            ['name' => 'Fajar Setiawan', 'email' => 'fajar@example.com', 'whatsapp' => '+6281234567901'],
            ['name' => 'Ani Rahayu', 'email' => 'ani@example.com', 'whatsapp' => '+6281234567902'],
        ];
        
        foreach ($teamData as $user) {
            $userId = DB::table('users')->insertGetId([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make('password123'),
                'google_id' => rand(0, 1) ? Str::random(21) : null,
                'role' => 'team',
                'photo_profile' => 'profiles/' . Str::slug($user['name']) . '.jpg',
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $userIds[] = $userId;
        }

        // ========== NICHE ACCOUNT ==========
        $niches = [
            ['name' => 'Teknologi & Gadget', 'description' => 'Konten tentang teknologi terbaru dan gadget'],
            ['name' => 'Fashion & Kecantikan', 'description' => 'Trend fashion dan tips kecantikan'],
            ['name' => 'Makanan & Memasak', 'description' => 'Resep dan tutorial memasak'],
            ['name' => 'Travel & Petualangan', 'description' => 'Vlog perjalanan dan konten petualangan'],
            ['name' => 'Fitness & Kesehatan', 'description' => 'Rutinitas olahraga dan tips kesehatan'],
            ['name' => 'Gaming', 'description' => 'Review game dan konten gameplay'],
            ['name' => 'Edukasi & Pembelajaran', 'description' => 'Konten edukasi dan tutorial'],
            ['name' => 'Komedi & Hiburan', 'description' => 'Sketsa lucu dan konten hiburan'],
            ['name' => 'Bisnis & Keuangan', 'description' => 'Tips bisnis dan nasihat keuangan'],
            ['name' => 'Gaya Hidup', 'description' => 'Kehidupan sehari-hari dan vlog pribadi'],
            ['name' => 'Otomotif', 'description' => 'Review mobil dan konten otomotif'],
            ['name' => 'Dekorasi Rumah', 'description' => 'Desain interior dan perbaikan rumah'],
        ];
        
        $nicheIds = [];
        foreach ($niches as $niche) {
            $nicheId = DB::table('niche_account')->insertGetId(array_merge($niche, [
                'publish' => true,
                'total_used' => rand(5, 50),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            $nicheIds[] = $nicheId;
        }

        // ========== LEADERS ==========
        $leaderIds = [];
        $leaderUsers = array_slice($userIds, 1, 4); // Skip admin (index 0), take leaders (1-4)
        
        $leaderData = [
            ['tiktok' => 'budisantoso', 'instagram' => 'budi.santoso'],
            ['tiktok' => 'sariindah', 'instagram' => 'sari.indah'],
            ['tiktok' => 'rizkipratama', 'instagram' => 'rizki.pratama'],
            ['tiktok' => 'dewilestari', 'instagram' => 'dewi.lestari'],
        ];
        
        foreach ($leaderUsers as $index => $userId) {
            if (isset($leaderData[$index])) {
                $leaderId = DB::table('leaders')->insertGetId([
                    'user_id' => $userId,
                    'niche_id' => $nicheIds[$index % count($nicheIds)], // Use modulo to handle if leaders > niches
                    'tiktok_username' => $leaderData[$index]['tiktok'],
                    'instagram_username' => $leaderData[$index]['instagram'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $leaderIds[] = $leaderId;
            }
        }

        // ========== TEAMS ==========
        $teamIds = [];
        $teamUsers = array_slice($userIds, 5); // Skip admin (0) and leaders (1-4), take all remaining teams
        
        $jobdesks = [
            'Content Creator spesialis video pendek',
            'Editor video dan thumbnail',
            'Copywriter dan script writer',
            'Social media manager',
            'Analisis performa konten',
            'Strategi konten TikTok',
            'Manajemen Instagram',
            'Research trend terbaru',
        ];
        
        foreach ($teamUsers as $index => $userId) {
            $teamId = DB::table('teams')->insertGetId([
                'leader_id' => $leaderIds[$index % count($leaderIds)],
                'user_id' => $userId,
                'jobdesk' => $jobdesks[$index % count($jobdesks)],
                'readable_password' => 'tim' . ($index + 1) . '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $teamIds[] = $teamId;
        }

        // ========== CONTENT CATEGORY ==========
        $categories = [
            ['name' => 'Tutorial', 'description' => 'Panduan tutorial langkah demi langkah'],
            ['name' => 'Review Produk', 'description' => 'Review produk dan jasa'],
            ['name' => 'Vlog Harian', 'description' => 'Konten vlogging kehidupan sehari-hari'],
            ['name' => 'Challenge', 'description' => 'Tantangan seru dan trend terbaru'],
            ['name' => 'Tanya Jawab', 'description' => 'Sesi tanya jawab dengan followers'],
            ['name' => 'Behind the Scenes', 'description' => 'Konten di balik layar'],
            ['name' => 'Edukasi', 'description' => 'Konten pembelajaran dan edukasi'],
            ['name' => 'Hiburan', 'description' => 'Konten hiburan murni'],
            ['name' => 'Berita', 'description' => 'Berita dan update terbaru'],
            ['name' => 'Promosi', 'description' => 'Konten promosi dan marketing'],
        ];
        
        $categoryIds = [];
        foreach ($categories as $category) {
            $categoryId = DB::table('content_category')->insertGetId([
                'name' => $category['name'],
                'description' => $category['description'],
                'publish' => 1, // true
                'total_used' => rand(10, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $categoryIds[] = $categoryId;
        }

        // ========== TASKS ==========
        // $taskIds = [];
        // $taskDescriptions = [
        //     'Buat konten tutorial memasak nasi goreng spesial',
        //     'Review smartphone terbaru dari brand ternama',
        //     'Vlog perjalanan ke Bali minggu ini',
        //     'Challenge ice bucket versi Indonesia',
        //     'Q&A session dengan followers tentang tips content creation',
        //     'Behind the scenes pembuatan konten video profesional',
        //     'Edukasi tentang pentingnya digital marketing',
        //     'Konten hiburan sketsa komedi situasi sehari-hari',
        //     'Update berita teknologi terbaru kuartal ini',
        //     'Promosi produk fashion kolaborasi dengan brand lokal',
        //     'Buat konten workout routine untuk pemula',
        //     'Review tempat makan hits di Jakarta',
        //     'Vlog daily routine sebagai content creator',
        //     'Challenge 5 days productivity boost',
        //     'Tips and tricks photography untuk pemula',
        // ];
        
        // foreach ($taskDescriptions as $index => $description) {
        //     $taskId = DB::table('tasks')->insertGetId([
        //         'leader_id' => $leaderIds[array_rand($leaderIds)],
        //         'team_id' => $teamIds[array_rand($teamIds)],
        //         'description' => $description,
        //         'status' => ['To Do', 'In Progress', 'Done', 'Missed'][rand(0, 3)],
        //         'due_date' => Carbon::now()->addDays(rand(1, 30))->format('Y-m-d'),
        //         'completed_at' => rand(0, 1) ? Carbon::now()->subDays(rand(1, 10)) : null,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $taskIds[] = $taskId;
        // }

        // // ========== CONTENT ==========
        // $contentIds = [];
        // $contentTitles = [
        //     'Tutorial Masak Nasi Goreng Spesial Ala Chef',
        //     'Review iPhone 15: Worth It atau Tidak?',
        //     'Vlog Liburan ke Raja Ampat yang Memukau',
        //     'Challenge 24 Jam Tanpa Smartphone',
        //     'Q&A: Jawab Pertanyaan Followers Terfavorit',
        //     'Behind The Scene: Produksi Konten Profesional',
        //     'Edukasi Crypto untuk Pemula 2024',
        //     'Sketsa Komedi: Kehidupan Kantor yang Lucu',
        //     'Berita Teknologi: AI Revolution Terbaru',
        //     'Promosi Fashion Local Brand Terbaik',
        //     'Workout Routine 15 Menit untuk Hasil Maksimal',
        //     'Review 10 Tempat Makan Terenak di Bandung',
        //     'Daily Routine Sebagai Full Time Content Creator',
        //     'Challenge 7 Hari Belajar Coding',
        //     'Tips Photography dengan Smartphone Biasa',
        //     'Tutorial Makeup Natural untuk Pemula',
        //     'Review Laptop Gaming Budget 10 Juta',
        //     'Vlog Menjelajahi Hidden Gem Jogja',
        //     'Challenge Memasak dengan Bahan Sembarang',
        //     'Q&A tentang Dunia Content Creation',
        // ];
        
        // foreach ($contentTitles as $index => $title) {
        //     $contentId = DB::table('content')->insertGetId([
        //         'uuid' => Str::uuid(),
        //         'leader_id' => $leaderIds[array_rand($leaderIds)],
        //         'team_id' => $teamIds[array_rand($teamIds)],
        //         'content_category_id' => $categoryIds[array_rand($categoryIds)],
        //         'platform' => ['tiktok', 'instagram'][rand(0, 1)],
        //         'title' => $title,
        //         'short_description' => 'Deskripsi singkat untuk ' . strtolower($title),
        //         'description' => 'Ini adalah deskripsi lengkap untuk konten ' . $title . '. Konten ini berisi berbagai informasi menarik dan edukatif yang akan dibagikan kepada audience.',
        //         'hashtags' => json_encode(['indonesia', 'viral', 'trending', 'content', 'creator', 'indocreator']),
        //         'ai_generated' => rand(0, 1),
        //         'status' => ['draft', 'scheduled', 'uploaded', 'archived'][rand(0, 3)],
        //         'estimated_duration_sec' => rand(30, 300),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $contentIds[] = $contentId;
        // }

        // // ========== FILES MEDIA ==========
        // $mediaIds = [];
        // for ($i = 1; $i <= 25; $i++) {
        //     $type = ['image', 'video', 'thumbnail', 'other'][rand(0, 3)];
        //     $mediaId = DB::table('files_media')->insertGetId([
        //         'hash' => hash('sha256', Str::random(40) . $i),
        //         'path' => 'media/' . $type . '/konten_' . $i . '.' . ($type == 'video' ? 'mp4' : 'jpg'),
        //         'type' => $type,
        //         'mime_type' => $type == 'video' ? 'video/mp4' : 'image/jpeg',
        //         'size' => rand(1000000, 50000000),
        //         'meta' => json_encode([
        //             'width' => 1920, 
        //             'height' => 1080, 
        //             'duration' => $type == 'video' ? rand(30, 300) : null,
        //             'bitrate' => $type == 'video' ? '2500kbps' : null
        //         ]),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $mediaIds[] = $mediaId;
        // }

        // // ========== CONTENT MEDIA ==========
        // for ($i = 1; $i <= 20; $i++) {
        //     DB::table('content_media')->insert([
        //         'content_id' => $contentIds[array_rand($contentIds)],
        //         'files_media_id' => $mediaIds[array_rand($mediaIds)],
        //         'role' => ['main', 'secondary', 'preview', 'draft'][rand(0, 3)],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // ========== SCHEDULE ==========
        // $scheduleIds = [];
        // for ($i = 1; $i <= 15; $i++) {
        //     $scheduleTime = Carbon::now()->addDays(rand(1, 60))->addHours(rand(1, 24));
        //     $scheduleId = DB::table('schedule')->insertGetId([
        //         'content_id' => $contentIds[array_rand($contentIds)],
        //         'schedule_time' => $scheduleTime,
        //         'reminder_time' => $scheduleTime->subHours(rand(1, 6)),
        //         'status' => ['pending', 'done', 'missed'][rand(0, 2)],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $scheduleIds[] = $scheduleId;
        // }

        // // ========== REMINDERS ==========
        // for ($i = 1; $i <= 10; $i++) {
        //     DB::table('reminders')->insert([
        //         'schedule_id' => $scheduleIds[array_rand($scheduleIds)],
        //         'sent_via' => ['whatsapp', 'email'][rand(0, 1)],
        //         'sent_at' => Carbon::now()->subHours(rand(1, 48)),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // ========== AI GENERATIONS ==========
        // $aiKeywords = [
        //     'masakan indonesia', 'teknologi terbaru', 'fashion muslim', 'travel lokal',
        //     'olahraga rumah', 'game mobile', 'edukasi finansial', 'komedi situasi',
        //     'berita crypto', 'promosi usaha', 'fitness pemula', 'kuliner street food',
        //     'daily vlog', 'challenge seru', 'photography tips', 'makeup tutorial',
        //     'review gadget', 'hidden gem', 'memasak challenge', 'qna creator'
        // ];
        
        // for ($i = 1; $i <= 15; $i++) {
        //     DB::table('ai_generations')->insert([
        //         'team_id' => $teamIds[array_rand($teamIds)],
        //         'content_id' => rand(0, 1) ? $contentIds[array_rand($contentIds)] : null,
        //         'platform' => ['tiktok', 'instagram'][rand(0, 1)],
        //         'keyword' => $aiKeywords[array_rand($aiKeywords)],
        //         'judul_rekomendasi' => 'Rekomendasi Judul Menarik untuk Konten ' . $i,
        //         'hashtag_rekomendasi' => '#viralindonesia #trending #contentcreator #indocreator #digital',
        //         'deskripsi_rekomendasi' => 'Ini adalah deskripsi rekomendasi yang dihasilkan oleh AI untuk membuat konten yang lebih engaging dan menarik perhatian audience.',
        //         'skenario' => 'Skenario konten yang direkomendasikan: pembukaan yang menarik, konten utama yang informatif, dan penutup yang mengajak interaksi.',
        //         'saved_as_draft' => rand(0, 1),
        //         'created_at' => Carbon::now()->subDays(rand(1, 30)),
        //     ]);
        // }

        // // ========== TASK CONTENT ==========
        // for ($i = 1; $i <= 12; $i++) {
        //     DB::table('task_content')->insert([
        //         'content_id' => $contentIds[array_rand($contentIds)],
        //         'task_id' => $taskIds[array_rand($taskIds)],
        //         'team_id' => $teamIds[array_rand($teamIds)],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        $this->command->info('Database berhasil di-seed!');
        $this->command->info('Statistik Data:');
        $this->command->info('Users: 15 data');
        $this->command->info('Niche: 12 data'); 
        $this->command->info('Leaders: 4 data');
        $this->command->info('Teams: 10 data');
        $this->command->info('Categories: 10 data');
        $this->command->info('Tasks: 15 data');
        $this->command->info('Content: 20 data');
        $this->command->info('Media: 25 data');
        $this->command->info('Relations: Content-Media (20), Task-Content (12)');
        $this->command->info('Schedule: 15 data');
        $this->command->info('Reminders: 10 data');
        $this->command->info('AI Generations: 15 data');
    }
}