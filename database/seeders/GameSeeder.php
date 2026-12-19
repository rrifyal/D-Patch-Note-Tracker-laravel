<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh Patch Note Tracker: 4 game, 9 patch note, 32 perubahan.
 * Tiga game pertama diambil dari supabase/seed.sql versi React; game keempat
 * (Counter-Strike 2) ditambahkan pada versi Laravel.
 * Aman dijalankan berulang: game dan patch note memakai updateOrCreate,
 * perubahan pada tiap patch note disusun ulang dari data seed.
 */
class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends: Bang Bang',
                'genre' => 'MOBA',
                'developer' => 'Moonton',
                'description' => 'Game MOBA lima-lawan-lima yang sangat populer di Asia Tenggara. Setiap hero menerima penyesuaian berkala melalui patch note untuk menjaga keseimbangan meta.',
                'cover_url' => '/images/games/mobile-legends.png',
                // Logo resmi Mobile Legends: Bang Bang (transparan).
                'patch_notes' => [
                    [
                        'version' => '1.9.20',
                        'title' => 'Penyesuaian Assassin dan Perbaikan Rank',
                        'release_date' => '2026-10-15',
                        'summary' => 'Patch ini fokus menyeimbangkan hero assassin yang terlalu dominan, sekaligus memperbaiki beberapa bug pada sistem rank dan matchmaking.',
                        'content' => 'Perubahan utama meliputi penyesuaian damage assassin, perbaikan cooldown skill, dan perlindungan bintang tambahan pada divisi Epic ke atas.',
                        'changes' => [
                            ['category' => 'nerf', 'title' => 'Ling', 'description' => 'Damage Tempest of the Dragon dikurangi 8% pada level awal dan scaling physical attack diturunkan dari 1.2 menjadi 1.1.'],
                            ['category' => 'buff', 'title' => 'Fanny', 'description' => 'Steel Cable kini memberikan tambahan 5% movement speed selama 2 detik setelah berhasil mengenai dinding.'],
                            ['category' => 'fix', 'title' => 'Zilong', 'description' => 'Memperbaiki bug cooldown Dragon Spear yang kadang tidak ter-reset setelah eliminasi.'],
                            ['category' => 'fitur_baru', 'title' => 'Sistem Rank', 'description' => 'Menambahkan proteksi bintang tambahan bagi pemain yang kalah dua kali berturut-turut di divisi Epic ke atas.'],
                        ],
                    ],
                    [
                        'version' => '1.9.14',
                        'title' => 'Patch September: Markman dan Tank',
                        'release_date' => '2026-09-05',
                        'summary' => 'Buff beberapa tank jungler, nerf markman dengan win rate tinggi, dan penyesuaian item defense.',
                        'content' => 'Tank jungler mendapat sustain tambahan sementara markman berkinerja tinggi kehilangan sebagian attack speed bonus.',
                        'changes' => [
                            ['category' => 'buff', 'title' => 'Belerick', 'description' => 'Passive Nature\'s Grasp kini memulihkan 1.5% max HP per detik saat menerima serangan, naik dari 1%.'],
                            ['category' => 'buff', 'title' => 'Hylos', 'description' => 'Base HP dinaikkan 120 poin dan slow dari Ring of Punishment diperpanjang menjadi 1.5 detik.'],
                            ['category' => 'nerf', 'title' => 'Ixia', 'description' => 'Attack speed bonus dari passive dikurangi dari 30% menjadi 20% pada semua level.'],
                            ['category' => 'fix', 'title' => 'Item Antique Cuirass', 'description' => 'Memperbaiki efek pengurangan physical attack yang tidak muncul pada musuh dengan shield aktif.'],
                        ],
                    ],
                    [
                        'version' => '1.9.02',
                        'title' => 'Pembukaan Musim Baru',
                        'release_date' => '2026-07-20',
                        'summary' => 'Awal musim baru dengan penyesuaian jungle, buff monster, dan hadiah ranked terbaru.',
                        'content' => 'Musim baru dibuka dengan monster jungle tambahan dan penyesuaian hadiah ranked.',
                        'changes' => [
                            ['category' => 'fitur_baru', 'title' => 'Jungle', 'description' => 'Menambahkan monster baru "Frost Crab" di area river yang memberikan shield sementara setelah dikalahkan.'],
                            ['category' => 'buff', 'title' => 'Granger', 'description' => 'Damage Rhapsody dikembalikan ke angka sebelum nerf musim lalu (buff 6%).'],
                            ['category' => 'nerf', 'title' => 'Fredrinn', 'description' => 'Cooldown Crystal Energy dinaikkan dari 12 detik menjadi 14 detik.'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'VALORANT',
                'genre' => 'FPS / Tactical Shooter',
                'developer' => 'Riot Games',
                'description' => 'Game tembak taktis 5v5 dengan agen yang memiliki kemampuan unik. Patch note-nya mengatur keseimbangan agen dan peta kompetitif.',
                'cover_url' => '/images/games/valorant.png',
                'patch_notes' => [
                    [
                        'version' => '10.08',
                        'title' => 'Penyesuaian Duelist dan Peta',
                        'release_date' => '2026-10-01',
                        'summary' => 'Nerf kemampuan inisiasi Raze, buff utility Skye, serta perbaikan pada peta Ascent dan Lotus.',
                        'content' => 'Fokus patch adalah mengurangi kekuatan entry duelis sekaligus memberi ruang pada duelist pendukung.',
                        'changes' => [
                            ['category' => 'nerf', 'title' => 'Raze', 'description' => 'Blast Pack kini hanya dapat membeli 1 buah dan damage-nya dikurangi dari 60 menjadi 45.'],
                            ['category' => 'buff', 'title' => 'Skye', 'description' => 'Regrowth kini menyembuhkan diri sendiri sebesar 20% dari total heal, sebelumnya 0%.'],
                            ['category' => 'fix', 'title' => 'Ascent', 'description' => 'Memperbaiki celah pada dinding mid courtyard yang membuat pemain bisa melihat kubu musuh tanpa terdeteksi.'],
                            ['category' => 'fitur_baru', 'title' => 'Sistem Komunikasi', 'description' => 'Menambahkan preset pesan cepat "Enemy util here" pada menu komunikasi.'],
                        ],
                    ],
                    [
                        'version' => '10.04',
                        'title' => 'Patch Kontrol dan Sentinel',
                        'release_date' => '2026-08-12',
                        'summary' => 'Penyesuaian controller dengan pick rate rendah, buff sentinel, dan update perilaku smoke.',
                        'content' => 'Controller kurang populer menerima buff durasi, sementara sentinel lebih tahan terhadap spray pendek.',
                        'changes' => [
                            ['category' => 'buff', 'title' => 'Harbor', 'description' => 'Durasi Cove ditambah dari 7 detik menjadi 8.5 detik dan radius bertambah 10%.'],
                            ['category' => 'buff', 'title' => 'Killjoy', 'description' => 'Health Turret dinaikkan dari 100 menjadi 125 sehingga lebih sulit dihancurkan dengan spray pendek.'],
                            ['category' => 'nerf', 'title' => 'Viper', 'description' => 'Fuel consumption Snake Bite dinaikkan 15% per detik.'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Genshin Impact',
                'genre' => 'Action RPG',
                'developer' => 'HoYoverse',
                'description' => 'Game action RPG dunia terbuka dengan sistem reaksi elemental. Patch biasanya membawa penyesuaian karakter, domain, dan event musiman.',
                'cover_url' => '/images/games/genshin-impact.png',
                'patch_notes' => [
                    [
                        'version' => '6.1',
                        'title' => 'Update 6.1: Optimalisasi Reaksi Elemental',
                        'release_date' => '2026-09-24',
                        'summary' => 'Penyesuaian reaksi elemental, perbaikan domain, dan penambahan event musiman.',
                        'content' => 'Reaksi Hyperbloom mengalami kenaikan damage sementara Vaporize terhadap musuh tahan tinggi dikurangi.',
                        'changes' => [
                            ['category' => 'buff', 'title' => 'Reaksi Hyperbloom', 'description' => 'Damage Hyperbloom dinaikkan dari 1.0 menjadi 1.1 kali elemental mastery.'],
                            ['category' => 'nerf', 'title' => 'Reaksi Vaporize', 'description' => 'Multiplier Vaporize terhadap musuh dengan resistensi tinggi dikurangi 5%.'],
                            ['category' => 'fix', 'title' => 'Domain Emblem of Severed Fate', 'description' => 'Memperbaiki bug debuff Foul Legacy yang tetap aktif setelah domain selesai.'],
                            ['category' => 'fitur_baru', 'title' => 'Event', 'description' => 'Event "Windblume Memories" dengan reward primogem dan senjata 4 bintang.'],
                        ],
                    ],
                    [
                        'version' => '5.8',
                        'title' => 'Update 5.8: Peta Baru dan Kualitas Hidup',
                        'release_date' => '2026-07-16',
                        'summary' => 'Area baru di Natlan, peningkatan navigasi artifact, dan penyesuaian karakter.',
                        'content' => 'Sistem artifact mendapat fitur loadout dan penyaringan berdasar stat utama.',
                        'changes' => [
                            ['category' => 'fitur_baru', 'title' => 'Sistem Artifact', 'description' => 'Menambahkan fitur loadout artifact dan penyaringan berdasarkan stat utama.'],
                            ['category' => 'buff', 'title' => 'Dehya', 'description' => 'Damage Redirection dari passive dinaikkan dan durasi Golden Forged Form diperpanjang 2 detik.'],
                            ['category' => 'fix', 'title' => 'Navigasi', 'description' => 'Memperbaiki marker quest yang kadang tidak muncul di area Natlan.'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Counter-Strike 2',
                'genre' => 'FPS / Tactical Shooter',
                'developer' => 'Valve',
                'description' => 'Game tembak taktis lima-lawan-lima berbasis ekonomi ronde. Setiap patch note biasanya menyesuaikan keseimbangan senjata, utilitas, dan peta kompetitif.',
                'cover_url' => '/images/games/cs2.jpg',
                'patch_notes' => [
                    [
                        'version' => '1.40.8.0',
                        'title' => 'Penyesuaian Rifle dan Perbaikan Peta',
                        'release_date' => '2026-10-09',
                        'summary' => 'Nerf M4A1-S, buff Galil AR, serta perbaikan bug smoke dan hitbox di beberapa peta kompetitif.',
                        'content' => 'Update ini menyeimbangkan rifle kelas menengah dan memperbaiki beberapa masalah utilitas yang sering dikeluhkan pemain di mode Premier.',
                        'changes' => [
                            ['category' => 'nerf', 'title' => 'M4A1-S', 'description' => 'Damage jarak jauh dikurangi dari 35 menjadi 33 dan akurasi saat bergerak sedikit diturunkan.'],
                            ['category' => 'buff', 'title' => 'Galil AR', 'description' => 'Harga diturunkan dari $1800 menjadi $1700 dan recoil tembakan awal dikurangi 10%.'],
                            ['category' => 'fix', 'title' => 'Inferno', 'description' => 'Memperbaiki bug smoke yang kadang tidak memadamkan api di area Banana.'],
                            ['category' => 'fitur_baru', 'title' => 'Statistik Ronde', 'description' => 'Menambahkan panel statistik akhir ronde yang menampilkan damage dan utility yang dipakai tiap pemain.'],
                        ],
                    ],
                    [
                        'version' => '1.39.9.0',
                        'title' => 'Update September: Ekonomi Ronde dan Pistol',
                        'release_date' => '2026-09-12',
                        'summary' => 'Penyesuaian hadiah ekonomi, nerf Desert Eagle, dan peningkatan sistem peringkat Premier.',
                        'content' => 'Perubahan fokus pada keseimbangan ekonomi setelah pistol round dan transparansi perhitungan poin peringkat Premier.',
                        'changes' => [
                            ['category' => 'nerf', 'title' => 'Desert Eagle', 'description' => 'Recovery akurasi setelah tembakan dikembalikan dari 0,25 detik menjadi 0,3 detik.'],
                            ['category' => 'buff', 'title' => 'P250', 'description' => 'Damage jarak dekat dinaikkan dari 38 menjadi 40 sehingga lebih kompetitif di pistol round.'],
                            ['category' => 'fitur_baru', 'title' => 'Peringkat Premier', 'description' => 'Menampilkan rincian poin peringkat per ronde dan riwayat pertandingan terakhir di menu profil.'],
                        ],
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($games): void {
            foreach ($games as $gameData) {
                $patchNotes = $gameData['patch_notes'];
                unset($gameData['patch_notes']);

                $game = Game::updateOrCreate(['name' => $gameData['name']], $gameData);

                foreach ($patchNotes as $noteData) {
                    $changes = $noteData['changes'];
                    unset($noteData['changes']);

                    $patchNote = $game->patchNotes()->updateOrCreate(
                        ['version' => $noteData['version']],
                        $noteData,
                    );

                    $patchNote->changes()->delete();
                    $patchNote->changes()->createMany($changes);
                }
            }
        });
    }
}
