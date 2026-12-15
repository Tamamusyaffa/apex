<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ApexSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        if ($this->db->table('users')->countAllResults() === 0) {
            $this->db->table('users')->insert([
                'name'       => 'Admin Apex',
                'email'      => 'admin@apexeventorganizer.id',
                'password'   => password_hash('ApexAdmin2026!', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Seed semua pengaturan default yang belum ada di database.
        // Pengaturan yang sudah ada tidak ditimpa agar konten admin aman.
        $apexConfig = config('Apex');
        $existing   = array_column(
            $this->db->table('site_settings')->select('setting_key')->get()->getResultArray(),
            'setting_key'
        );

        $defaults = [];

        foreach ($apexConfig->settingFields as $key => $meta) {
            $defaults[$key] = [
                'value' => (string) ($meta['default'] ?? ''),
                'group' => $meta['group'] ?? 'general',
            ];
        }

        foreach ($apexConfig->settingUploads as $key => $meta) {
            $defaults[$key] = [
                'value' => (string) ($meta['default'] ?? ''),
                'group' => $meta['group'] ?? 'general',
            ];
        }

        foreach ($defaults as $key => $meta) {
            if (in_array($key, $existing, true)) {
                continue;
            }

            $this->db->table('site_settings')->insert([
                'setting_key'   => $key,
                'setting_value' => $meta['value'],
                'setting_group' => $meta['group'],
                'updated_at'    => $now,
            ]);
        }

        if ($this->db->table('events')->countAllResults() === 0) {
            $this->seedEvents($now);
        }

        if ($this->db->table('articles')->countAllResults() === 0) {
            $this->seedArticles($now);
        }

        if ($this->db->table('pages')->countAllResults() === 0) {
            $this->seedPages($now);
        }

        if ($this->db->tableExists('portfolios') && $this->db->table('portfolios')->countAllResults() === 0) {
            $this->seedPortfolios($now);
        }

        if ($this->db->table('contact_messages')->countAllResults() === 0) {
            $this->db->table('contact_messages')->insertBatch([
                [
                    'name'       => 'Dina Rahman',
                    'email'      => 'dina.rahman@example.com',
                    'phone'      => '0812 3456 7788',
                    'subject'    => 'Tanya paket camping keluarga',
                    'message'    => 'Halo Apex, saya ingin membawa keluarga (2 dewasa, 2 anak usia 8 dan 11) untuk camping. Apakah ada paket yang ramah anak bulan depan? Terima kasih.',
                    'is_read'    => 0,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
                ],
                [
                    'name'       => 'Raka Pratama',
                    'email'      => 'raka.pratama@example.com',
                    'phone'      => '0857 8899 1122',
                    'subject'    => 'Kerja sama team building 40 orang',
                    'message'    => 'Kami dari perusahaan teknologi di Jakarta. Sedang mencari vendor outbound untuk 40 peserta dengan konsep outdoor. Boleh dikirim proposal dan range budgetnya?',
                    'is_read'    => 0,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                ],
            ]);
        }
    }

    private function seedEvents(string $now): void
    {
        $events = [
            [
                'title'            => 'Pendakian Gunung Prau via Patak Banteng',
                'slug'             => 'pendakian-gunung-prau-via-patak-banteng',
                'category'         => 'hiking',
                'location'         => 'Dieng, Wonosobo, Jawa Tengah',
                'meeting_point'    => 'Basecamp Patak Banteng, Wonosobo',
                'start_date'       => date('Y-m-d', strtotime('+18 days')),
                'end_date'         => date('Y-m-d', strtotime('+19 days')),
                'duration'         => '2 Hari 1 Malam',
                'difficulty'       => 'Menengah',
                'price'            => 750000,
                'quota'            => 24,
                'excerpt'          => 'Saksikan lautan awan dan deretan puncak Sindoro–Sumbing dari ketinggian 2.565 mdpl. Cocok untuk pendaki pemula yang ingin pengalaman tak terlupakan.',
                'description'      => <<<'HTML'
<p>Gunung Prau adalah salah satu pendakian paling bersahabat di Jawa Tengah, tetapi tetap menyajikan pemandangan kelas dunia. Jalur Patak Banteng menawarkan tanjakan bertahap dengan banyak titik istirahat, sehingga sangat cocok bagi pendaki pemula yang didampingi.</p>
<h2>Yang membuat trip ini istimewa</h2>
<p>Kami mengatur start agar kamu tiba di puncak tepat saat matahari terbit. Di sisi timur, siluet Gunung Sindoro dan Sumbing muncul perlahan dari balik lautan awan. Di sisi lain, kamu bisa melihat kompleks Dieng dan hamparan perbukitan hijau.</p>
<ul>
<li>Pemandu lokal bersertifikat dan porter berpengalaman.</li>
<li>Peralatan camping lengkap, tenda, matras, dan sleeping bag.</li>
<li>Makanan hangat 4 kali selama perjalanan dan kopi di puncak.</li>
<li>Dokumentasi foto bersama fotografer Apex.</li>
</ul>
<h2>Persiapan fisik</h2>
<p>Rute ini membutuhkan sekitar 3–4 jam pendakian normal. Kami menyarankan peserta rutin berjalan kaki atau naik tangga 2–3 minggu sebelum keberangkatan. Tim Apex akan mengirimkan panduan packing lengkap setelah pendaftaran dikonfirmasi.</p>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Hari 1 — Menuju Basecamp & Mendaki</h3>
<p>Pukul 07.00 berkumpul di titik jemput Yogyakarta, perjalanan menuju Wonosobo. Tiba di basecamp, makan siang, briefing, dan mulai mendaki pukul 13.00. Camp didirikan sebelum matahari terbenam.</p>
<h3>Hari 2 — Golden Sunrise & Turun Gunung</h3>
<p>Bangun pukul 03.30, summit attack ke puncak Prau untuk menikmati sunrise. Setelah sarapan dan packing, turun ke basecamp dan kembali ke Yogyakarta.</p>
HTML,
                'facilities'       => "Transportasi PP Yogyakarta–Wonosobo\nTiket masuk dan registrasi pendakian\nPemandu & porter\nTenda, matras, sleeping bag\n4x makan + snack\nDokumentasi\nAsuransi perjalanan",
                'image'            => 'uploads/events/pendakian-prau.jpg',
                'featured'         => 1,
                'status'           => 'published',
                'meta_title'       => 'Open Trip Pendakian Gunung Prau 2D1N — Apex Event Organizer',
                'meta_description' => 'Ikuti open trip pendakian Gunung Prau via Patak Banteng bersama Apex. Sunrise lautan awan, guide lokal, alat camping lengkap, dan dokumentasi.',
            ],
            [
                'title'            => 'Sunrise Camping di Bukit Sikunir',
                'slug'             => 'sunrise-camping-di-bukit-sikunir',
                'category'         => 'camping',
                'location'         => 'Dieng, Wonosobo, Jawa Tengah',
                'meeting_point'    => 'Alun-Alun Wonosobo',
                'start_date'       => date('Y-m-d', strtotime('+31 days')),
                'end_date'         => date('Y-m-d', strtotime('+32 days')),
                'duration'         => '2 Hari 1 Malam',
                'difficulty'       => 'Mudah',
                'price'            => 650000,
                'quota'            => 30,
                'excerpt'          => 'Bermalam di bukit, bangun untuk golden sunrise, dan nikmati udara Dieng yang sejuk. Trip santai untuk kamu yang ingin kabur sebentar dari rutinitas.',
                'description'      => <<<'HTML'
<p>Bukit Sikunir terkenal dengan sunrise-nya yang berwarna emas. Kami mengajakmu menikmatinya tanpa terburu-buru: camping di area yang tenang, api unggun hangat, dan pagi yang tidak perlu dikejar.</p>
<p>Trip ini dirancang untuk peserta yang ingin camping dengan nyaman. Tenda sudah disiapkan, toilet tersedia, dan jalan menuju titik pandang hanya sekitar 30 menit dari camp.</p>
<h2>Highlight</h2>
<ul>
<li>Camp di ketinggian dengan udara Dieng yang segar.</li>
<li>Sunrise di Sikunir dan Telaga Cebong yang berkabut.</li>
<li>Makan malam barbeque dan api unggun.</li>
<li>Sarapan pagi dengan pemandangan pegunungan.</li>
</ul>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Hari 1</h3>
<p>Berkumpul di Yogyakarta pagi hari, menuju Dieng. Makan siang, check-in camp, jelajah sekitar, lalu barbeque dan api unggun malam.</p>
<h3>Hari 2</h3>
<p>Bangun dini hari untuk mendaki Bukit Sikunir. Setelah sunrise dan sarapan, kami turun, packing, dan mampir ke kawah Sikidang sebelum kembali.</p>
HTML,
                'facilities'       => "Transportasi dari Yogyakarta\nTenda & perlengkapan camping\nMakan 5x + barbeque\nTiket wisata Dieng\nPemandu\nDokumentasi\nAsuransi perjalanan",
                'image'            => 'uploads/events/sunrise-sikunir.jpg',
                'featured'         => 1,
                'status'           => 'published',
                'meta_title'       => 'Sunrise Camping Bukit Sikunir Dieng — Apex Event Organizer',
                'meta_description' => 'Camping santai di Bukit Sikunir, Dieng. Api unggun, barbeque, sunrise emas, dan pemandu berpengalaman bersama Apex.',
            ],
            [
                'title'            => 'Rafting Seru Sungai Elo, Magelang',
                'slug'             => 'rafting-seru-sungai-elo-magelang',
                'category'         => 'rafting',
                'location'         => 'Sungai Elo, Magelang, Jawa Tengah',
                'meeting_point'    => 'Basecamp Elo, Magelang',
                'start_date'       => date('Y-m-d', strtotime('+9 days')),
                'end_date'         => date('Y-m-d', strtotime('+9 days')),
                'duration'         => '1 Hari',
                'difficulty'       => 'Menengah',
                'price'            => 385000,
                'quota'            => 40,
                'excerpt'          => 'Arungi 12 kilometer jeram Sungai Elo yang seru dengan pemandangan hutan tropis. Ada jeram, ada tawa, dan pasti ada cerita seru.',
                'description'      => <<<'HTML'
<p>Sungai Elo menawarkan kombinasi sempurna antara adrenalin dan keindahan alam. Arusnya menantang tetapi tetap ramah untuk pemula. Kamu akan melewati belasan jeram dengan nama-nama unik, diapit rimbunnya hutan dan tebing sungai.</p>
<h2>Aman dan seru</h2>
<p>Setiap perahu didampingi guide bersertifikat. Pelampung dan helm wajib dipakai, dan sebelum start semua peserta mendapatkan safety briefing. Trip ini berlangsung sekitar 2,5–3 jam di sungai.</p>
<ul>
<li>12 km pengalaman rafting dengan 14 jeram.</li>
<li>Peralatan safety lengkap dan guide profesional.</li>
<li>Makan siang tradisional setelah rafting.</li>
<li>Dokumentasi action camera dan foto grup.</li>
</ul>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Pagi</h3>
<p>Kumpul di Yogyakarta pukul 07.00, perjalanan ke Magelang. Sampai di basecamp, sarapan ringan, safety briefing, dan mulai rafting pukul 10.00.</p>
<h3>Siang</h3>
<p>Finish di titik akhir, mandi, makan siang, dan sesi foto. Kembali ke Yogyakarta sore hari.</p>
HTML,
                'facilities'       => "Transportasi PP dari Yogyakarta\nTiket rafting & asuransi\nPeralatan safety\nGuide bersertifikat\nMakan siang\nDokumentasi\nShower & bilas",
                'image'            => 'uploads/events/rafting-sungai-elo.jpg',
                'featured'         => 1,
                'status'           => 'published',
                'meta_title'       => 'Rafting Sungai Elo Magelang — Apex Event Organizer',
                'meta_description' => 'Rafting seru di Sungai Elo Magelang bersama Apex. Jeram menantang, guide profesional, peralatan lengkap, cocok untuk pemula.',
            ],
            [
                'title'            => 'Ekspedisi Danau Segara Anak',
                'slug'             => 'ekspedisi-danau-segara-anak',
                'category'         => 'expedisi',
                'location'         => 'Gunung Rinjani, Lombok, NTB',
                'meeting_point'    => 'Bandara Lombok (LOP)',
                'start_date'       => date('Y-m-d', strtotime('+47 days')),
                'end_date'         => date('Y-m-d', strtotime('+51 days')),
                'duration'         => '5 Hari 4 Malam',
                'difficulty'       => 'Menantang',
                'price'            => 3200000,
                'quota'            => 12,
                'excerpt'          => 'Perjalanan lima hari melintasi punggungan Rinjani menuju danau vulkanik yang memukau. Untuk kamu yang siap keluar dari zona nyaman.',
                'description'      => <<<'HTML'
<p>Ini bukan trip biasa. Ekspedisi Segara Anak adalah perjalanan intensif selama lima hari, dirancang untuk petualang yang siap secara fisik dan mental. Kami membatasi peserta agar kualitas pendampingan tetap maksimal.</p>
<h2>Mengapa ikut ekspedisi ini?</h2>
<p>Rinjani memberikan lanskap yang terus berubah: savana, hutan tropis, punggungan berbatu, dan akhirnya Danau Segara Anak yang berwarna biru kehijauan. Di tepi danau, kami berkemah dan berendam di sumber air panas alami.</p>
<ul>
<li>Rute Pelawangan Sembalun–Senaru.</li>
<li>Rasio peserta dan tim pendukung 1:2.</li>
<li>Peralatan ekspedisi kelas gunung tinggi.</li>
<li>Pemandu bersertifikat dan porter profesional.</li>
<li>Makanan bergizi dan pemeriksaan kesehatan harian.</li>
</ul>
<p>Peserta wajib mengikuti sesi online persiapan fisik dan perlengkapan dua minggu sebelum keberangkatan.</p>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Hari 1 — Kedatangan & Briefing</h3>
<p>Penjemputan di Bandara Lombok, transfer ke Sembalun, akomodasi, dan briefing ekspedisi.</p>
<h3>Hari 2–3 — Pendakian & Camp Danau</h3>
<p>Mendaki menuju Plawangan Sembalun, camp, lalu turun ke Danau Segara Anak untuk bermalam dan menikmati air panas alami.</p>
<h3>Hari 4–5 — Punggungan Senaru & Kembali</h3>
<p>Naik ke Plawangan Senaru, camp terakhir, turun ke Senaru, dan transfer ke Bandara Lombok.</p>
HTML,
                'facilities'       => "Transportasi lokal Lombok\nHomestay 1 malam\nGuide & porter\nTenda, sleeping bag, matras\nMakan 3x sehari\nTiket TN Gunung Rinjani\nAsuransi ekspedisi\nPeralatan masak & logistik",
                'image'            => 'uploads/events/ekspedisi-segara-anak.jpg',
                'featured'         => 0,
                'status'           => 'published',
                'meta_title'       => 'Ekspedisi Rinjani & Danau Segara Anak 5D4N — Apex',
                'meta_description' => 'Ekspedisi Gunung Rinjani menuju Danau Segara Anak bersama Apex. Trip terbatas, pemandu profesional, logistik lengkap.',
            ],
            [
                'title'            => 'Campfire Team Retreat untuk Perusahaan',
                'slug'             => 'campfire-team-retreat-untuk-perusahaan',
                'category'         => 'team-building',
                'location'         => 'Kaliurang, Sleman, D.I. Yogyakarta',
                'meeting_point'    => 'Venue Apex Retreat, Kaliurang',
                'start_date'       => date('Y-m-d', strtotime('+26 days')),
                'end_date'         => date('Y-m-d', strtotime('+27 days')),
                'duration'         => '2 Hari 1 Malam',
                'difficulty'       => 'Mudah',
                'price'            => 975000,
                'quota'            => 50,
                'excerpt'          => 'Keluar dari ruang meeting, masuk ke hutan. Program team building berbasis petualangan yang dirancang khusus untuk budaya dan tujuan timmu.',
                'description'      => <<<'HTML'
<p>Tim yang hebat tidak tumbuh hanya di ruang meeting. Campfire Team Retreat membawa timmu ke alam untuk berkolaborasi, berkomunikasi, dan saling mengenal di luar peran pekerjaan.</p>
<h2>Dirancang untuk timmu</h2>
<p>Setiap program diawali dengan sesi discovery singkat. Kami menyesuaikan permainan, tantangan, dan refleksi dengan kebutuhan tim — apakah itu komunikasi, kepemimpinan, atau sekadar merayakan pencapaian bersama.</p>
<ul>
<li>Fasilitator berpengalaman dan sertifikasi outbound.</li>
<li>Permainan low-impact yang inklusif.</li>
<li>Api unggun, live acoustic, dan dinner bersama.</li>
<li>Ruang diskusi internal yang difasilitasi.</li>
<li>Dokumentasi foto dan video highlight.</li>
</ul>
<p>Paket tersedia untuk 20 hingga 100 peserta. Hubungi tim kami untuk proposal yang disesuaikan.</p>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Hari 1</h3>
<p>Kedatangan, welcome drink, ice breaking, dan sesi kelompok. Sore diisi tantangan outdoor, dilanjutkan barbeque dan api unggun.</p>
<h3>Hari 2</h3>
<p>Morning activity, sesi refleksi dan action plan, penutupan, lalu kembali ke kantor atau kota asal.</p>
HTML,
                'facilities'       => "Venue & akomodasi\nFasilitator & co-facilitator\nMakan 4x + coffee break\nPeralatan kegiatan\nApi unggun & live acoustic\nDokumentasi\nAsuransi peserta",
                'image'            => 'uploads/events/team-retreat.jpg',
                'featured'         => 0,
                'status'           => 'published',
                'meta_title'       => 'Team Building & Campfire Retreat Yogyakarta — Apex',
                'meta_description' => 'Program team building outdoor di Kaliurang Yogyakarta. Fasilitator profesional, api unggun, dokumentasi, dan proposal yang dapat disesuaikan.',
            ],
            [
                'title'            => 'Pendakian Gunung Gede via Cibodas',
                'slug'             => 'pendakian-gunung-gede-via-cibodas',
                'category'         => 'hiking',
                'location'         => 'Taman Nasional Gunung Gede Pangrango, Jawa Barat',
                'meeting_point'    => 'Basecamp Cibodas',
                'start_date'       => date('Y-m-d', strtotime('+58 days')),
                'end_date'         => date('Y-m-d', strtotime('+60 days')),
                'duration'         => '3 Hari 2 Malam',
                'difficulty'       => 'Menantang',
                'price'            => 1250000,
                'quota'            => 16,
                'excerpt'          => 'Jelajahi hutan hujan kuno, savana Surya Kencana, dan puncak Gede. Pendakian tiga hari untukmu yang ingin tantangan lebih dalam.',
                'description'      => <<<'HTML'
<p>Gunung Gede menyimpan salah satu ekosistem paling kaya di Jawa. Jalur Cibodas melewati air terjun, hutan lumut yang rimbun, dan savana Surya Kencana yang luas sebelum mendaki ke puncak.</p>
<p>Kami mendaki dengan ritme santai dan menghabiskan dua malam di dalam taman nasional. Fokus trip ini bukan hanya mencapai puncak, tetapi juga menikmati setiap lapisan hutan yang kita lewati.</p>
<h2>Yang perlu kamu tahu</h2>
<ul>
<li>Pendakian malam gelap dan berangin, siapkan layering yang tepat.</li>
<li>Jalur cukup panjang: total 27 km pulang-pergi.</li>
<li>Peserta wajib membawa surat kesehatan.</li>
<li>Kami membatasi 16 peserta untuk kenyamanan kelompok.</li>
</ul>
HTML,
                'itinerary'        => <<<'HTML'
<h3>Hari 1 — Cibodas–Kandang Badak</h3>
<p>Registrasi, mulai mendaki melewati Air Terjun Cibeureum, camp di Kandang Badak.</p>
<h3>Hari 2 — Puncak Gede & Surya Kencana</h3>
<p>Summit attack pagi, sarapan, lalu menjelajah savana Surya Kencana dan camp di area yang ditentukan.</p>
<h3>Hari 3 — Turun & Kembali</h3>
<p>Packing, turun ke Cibodas, dan perjalanan pulang ke Yogyakarta.</p>
HTML,
                'facilities'       => "Transportasi PP Yogyakarta–Cibodas\nSimaksi TNGGP\nGuide & porter\nKemah lengkap\nMakan 6x\nDokumentasi\nAsuransi pendakian",
                'image'            => 'uploads/events/pendakian-gede.jpg',
                'featured'         => 0,
                'status'           => 'published',
                'meta_title'       => 'Pendakian Gunung Gede via Cibodas 3D2N — Apex',
                'meta_description' => 'Trip pendakian Gunung Gede via Cibodas bersama Apex. Hutan hujan, savana Surya Kencana, guide lokal, dan logistik lengkap.',
            ],
        ];

        foreach ($events as $event) {
            $event['created_at'] = $now;
            $event['updated_at'] = $now;
            $this->db->table('events')->insert($event);
        }
    }

    private function seedArticles(string $now): void
    {
        $articles = [
            [
                'title'            => 'Panduan Mendaki Gunung untuk Pemula: 7 Hal yang Wajib Disiapkan',
                'slug'             => 'panduan-mendaki-gunung-untuk-pemula',
                'category'         => 'tips',
                'excerpt'          => 'Pendakian pertamamu tidak harus penuh drama. Ini tujuh hal yang perlu disiapkan agar perjalanan lebih aman, nyaman, dan menyenangkan.',
                'content'          => <<<'HTML'
<p>Mendaki gunung untuk pertama kali bisa terasa menegangkan. Ada banyak informasi di internet, dari daftar alat yang sepanjang dua halaman sampai kisah pendaki yang “tidak pernah olahraga tapi berhasil”. Kenyataannya, pendakian yang menyenangkan lahir dari persiapan yang wajar dan disiplin mengikuti rencana.</p>
<h2>1. Mulai dari gunung yang tepat</h2>
<p>Untuk pemula, pilih gunung dengan jalur jelas, durasi pendek, dan akses logistik yang baik. Gunung Prau, Bukit Sikunir, atau Gunung Andong adalah beberapa pilihan yang bersahabat. Hindari memulai dengan gunung yang membutuhkan teknik khusus atau lebih dari dua malam di jalur.</p>
<h2>2. Latih kaki, bukan hanya keberanian</h2>
<p>Empat minggu sebelum pendakian, jalan kaki 45–60 menit tiga kali seminggu. Tambahkan naik tangga atau tanjakan. Latihan ini jauh lebih berguna daripada membeli sepatu mahal tanpa pernah dipakai.</p>
<h2>3. Gunakan sistem layering</h2>
<p>Suhu gunung berubah cepat. Bawa base layer, mid layer, dan outer layer tahan angin/hujan. Hindari kaos katun untuk lapisan dalam karena menyimpan keringat dan membuat badan cepat dingin.</p>
<h2>4. Bawaan secukupnya</h2>
<p>Carrier 40–50 liter sudah cukup untuk trip 2D1N. Pastikan semua perlengkapan kering dibungkus plastik. Perlengkapan kelompok seperti tenda dan alat masak sebaiknya dibagi bersama teman satu tim.</p>
<h2>5. Air dan makanan yang tepat</h2>
<p>Bawa minimal 2–3 liter air untuk pendakian setengah hari, plus makanan dengan kalori padat seperti kacang, cokelat, roti gandum, dan buah kering. Makan teratur, meskipun tidak merasa lapar.</p>
<h2>6. Kenali cuaca dan jam berangkat</h2>
<p>Periksa prakiraan cuaca beberapa hari sebelumnya, tetapi tetap siap dengan perubahan. Mulai mendaki pagi dan hindari perjalanan malam di jalur yang belum kamu kenal. Jangan ragu kembali jika cuaca memburuk.</p>
<h2>7. Ikut guide atau operator yang tepat</h2>
<p>Jika ini pendakian pertamamu, operator yang baik akan membantumu dengan logistik, izin, dan keputusan di lapangan. Tanyakan rasio guide, pengalaman mereka, dan apa saja yang termasuk dalam paket sebelum membayar.</p>
<blockquote>Puncak adalah bonus. Kembali dengan selamat dan membawa cerita adalah tujuan sebenarnya.</blockquote>
HTML,
                'image'            => 'uploads/articles/panduan-pendaki-pemula.jpg',
                'author'           => 'Tim Apex',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-3 days')),
                'meta_title'       => 'Panduan Mendaki Gunung untuk Pemula — Apex Event Organizer',
                'meta_description' => 'Tujuh hal penting yang wajib disiapkan sebelum pendakian pertamamu, dari latihan fisik hingga memilih operator yang tepat.',
            ],
            [
                'title'            => 'Itinerary 2 Hari 1 Malam di Dieng: Sunrise, Kawah, dan Kopi Panas',
                'slug'             => 'itinerary-2-hari-1-malam-di-dieng',
                'category'         => 'destinasi',
                'excerpt'          => 'Dieng selalu punya alasan untuk dikunjungi. Ini susunan perjalanan santai dua hari yang bisa jadi inspirasimu untuk kabur sejenak dari rutinitas.',
                'content'          => <<<'HTML'
<p>Dieng terletak di ketinggian sekitar 2.000 mdpl, membuat udaranya sejuk sepanjang tahun. Dalam dua hari, kamu bisa merasakan sunrise di atas awan, menjelajah kawah, dan menutup perjalanan dengan secangkir kopi hangat.</p>
<h2>Hari 1 — Perjalanan santai ke dataran tinggi</h2>
<p>Berangkat pagi dari Yogyakarta atau Semarang. Setelah tiba, santap makan siang lokal dan check-in penginapan. Sore hari bisa dimulai dengan Kawah Sikidang, lalu berjalan santai di sekitar Telaga Warna. Jangan lupa berhenti di kafe dengan pemandangan perbukitan untuk menikmati matahari terbenam.</p>
<h2>Hari 1 — Malam yang tenang</h2>
<p>Suhu Dieng bisa turun hingga 10°C atau lebih rendah. Makan malam di warung lokal, lalu kembali ke penginapan untuk istirahat. Jika langit cerah, keluar sebentar dan lihat bintang-bintang. Pastikan alarm dipasang untuk dini hari.</p>
<h2>Hari 2 — Sunrise dan perjalanan pulang</h2>
<p>Mulai mendaki Bukit Sikunir sekitar pukul 04.00. Perjalanan memakan waktu 30–45 menit. Di puncak, hamparan awan dan siluet Gunung Sindoro akan menjadi pembuka hari yang sulit dilupakan. Turun, sarapan, lalu mampir ke pasar dan kebun teh sebelum kembali.</p>
<h2>Yang perlu dibawa</h2>
<ul>
<li>Jaket tebal, sarung tangan, dan beanie.</li>
<li>Sepatu yang nyaman untuk jalur tanah dan batu.</li>
<li>Air minum, camilan, dan power bank.</li>
<li>Uang tunai untuk tiket dan warung.</li>
</ul>
<p>Kalau ingin semua diurus, Apex membuka trip Sunrise Camping Sikunir secara berkala. Kamu hanya perlu datang, kami siapkan tenda, logistik, dan rutenya.</p>
HTML,
                'image'            => 'uploads/articles/sunrise-dieng.jpg',
                'author'           => 'Maya Anggita',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-9 days')),
                'meta_title'       => 'Itinerary Dieng 2D1N: Sunrise Sikunir dan Kawah — Apex',
                'meta_description' => 'Rencana perjalanan dua hari satu malam di Dieng: sunrise Sikunir, Kawah Sikidang, Telaga Warna, dan tips berkunjung.',
            ],
            [
                'title'            => 'Leave No Trace: Etika Sederhana yang Membuat Alam Tetap Liar',
                'slug'             => 'leave-no-trace-etika-menjaga-alam',
                'category'         => 'edukasi',
                'excerpt'          => 'Tidak semua jejak harus ditinggalkan. Kenali tujuh prinsip Leave No Trace dan cara menerapkannya dalam setiap petualanganmu.',
                'content'          => <<<'HTML'
<p>Alam yang masih asri bukan kebetulan. Di balik setiap jalur bersih dan puncak yang terawat, ada orang-orang yang memilih untuk tidak meninggalkan jejak. Prinsip Leave No Trace (LNT) adalah panduan universal untuk menikmati alam tanpa merusaknya.</p>
<h2>1. Rencanakan dengan matang</h2>
<p>Perencanaan mengurangi dampak. Bawa hanya yang dibutuhkan, pahami aturan kawasan, dan ketahui lokasi cuci tangan, toilet, serta titik sampah. Jika tidak ada tempat sampah, semua sampahmu kembali bersamamu.</p>
<h2>2. Berjalan di jalur yang ada</h2>
<p>Memotong jalur membuat erosi dan merusak vegetasi. Di area camping, pilih lokasi yang sudah terpakai dan hindari menaruh tenda di atas tanaman rapuh atau di tepi sumber air.</p>
<h2>3. Bawa semua sampahmu</h2>
<p>Termasuk tisu, kulit buah, dan puntung rokok. Sampah organik tetap sampah jika dibuang sembarangan. Bawa kantong khusus untuk sampah dan simpan sampai kamu menemukan tempat pembuangan yang benar.</p>
<h2>4. Jangan mengambil apa pun</h2>
<p>Batu, bunga, kerang, atau kayu mungkin tampak sepele, tetapi semuanya bagian dari ekosistem. Biarkan alam menjadi rumah, bukan toko suvenir.</p>
<h2>5. Minimalkan api</h2>
<p>Gunakan kompor untuk memasak. Jika membuat api unggun, gunakan tempat yang sudah disediakan, jaga api kecil, dan pastikan benar-benar mati sebelum ditinggalkan. Di musim kemarau, hindari api terbuka sepenuhnya.</p>
<h2>6. Hormati satwa liar</h2>
<p>Amati dari jarak aman dan jangan memberi makan. Makanan manusia dapat membuat hewan bergantung dan berbahaya. Jangan mendekat untuk berfoto, terutama saat hewan bersama anaknya.</p>
<h2>7. Jadilah teladan</h2>
<p>Ajarkan pada temanmu, tegur dengan cara yang baik, dan pilih operator yang menerapkan prinsip ini. Satu kelompok kecil yang konsisten bisa menginspirasi banyak orang.</p>
<p>Petualangan yang baik adalah petualangan yang bisa dinikmati oleh generasi berikutnya. Bukan hanya cerita kita.</p>
HTML,
                'image'            => 'uploads/articles/leave-no-trace.jpg',
                'author'           => 'Tim Apex',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-16 days')),
                'meta_title'       => 'Leave No Trace: 7 Etika Menjaga Alam Saat Berpetualang',
                'meta_description' => 'Panduan menerapkan prinsip Leave No Trace dalam hiking, camping, dan petualangan bersama Apex.',
            ],
            [
                'title'            => '5 Campsite Nyaman di Pulau Jawa untuk Camping Pertamamu',
                'slug'             => '5-campsite-nyaman-di-pulau-jawa',
                'category'         => 'rekomendasi',
                'excerpt'          => 'Ingin camping tanpa harus mendaki jauh? Lima lokasi ini menawarkan udara segar, fasilitas memadai, dan pemandangan yang bikin betah.',
                'content'          => <<<'HTML'
<p>Camping tidak harus identik dengan mendaki gunung atau membawa carrier 60 liter. Di Pulau Jawa, banyak campsite yang bisa dijangkau dengan kendaraan dan menawarkan fasilitas nyaman—tanpa menghilangkan sensasi tidur dekat alam.</p>
<h2>1. Campground Kaliurang, Yogyakarta</h2>
<p>Berada di lereng Merapi, udaranya sejuk dan aksesnya mudah. Banyak campsite menyediakan tenda siap pakai, toilet bersih, dan area api unggun. Cocok untuk keluarga atau camping pertama bareng teman kantor.</p>
<h2>2. Rancaupas, Ciwidey</h2>
<p>Terkenal dengan penangkaran rusa dan pemandian air panas, Rancaupas memiliki area camping yang luas. Suhu bisa cukup dingin di malam hari, jadi bawa jaket dan sleeping bag yang layak.</p>
<h2>3. Bukit Cinta Rawa Pening, Ambarawa</h2>
<p>Pemandangan danau dan perbukitan dari ketinggian membuat tempat ini favorit untuk camping santai. Fasilitas warung cukup lengkap, dan kamu bisa menyewa peralatan di sekitar lokasi.</p>
<h2>4. Puncak Bogor Campground</h2>
<p>Banyak pilihan kebun dan camping ground di kawasan Puncak dengan view kebun teh dan gunung. Pilih tempat yang dikelola dengan baik, pastikan akses jalan aman, dan hindari musim hujan ekstrem.</p>
<h2>5. Pantai Papuma, Jember</h2>
<p>Camping di tepi pantai memberikan pengalaman berbeda: suara ombak sepanjang malam dan langit terbuka. Perhatikan pasang-surut air dan pilih lokasi yang direkomendasikan pengelola.</p>
<h2>Checklist sebelum berangkat</h2>
<ul>
<li>Konfirmasi izin dan aturan lokasi.</li>
<li>Cek prakiraan cuaca dan suhu malam.</li>
<li>Bawa matras, sleeping bag, dan jaket.</li>
<li>Siapkan penerangan dan power bank.</li>
<li>Pastikan sampah dibawa pulang.</li>
</ul>
<p>Siap memulai? Apex menyediakan paket camping lengkap dengan tenda, logistik, dan pemandu untuk pengalaman pertamamu.</p>
HTML,
                'image'            => 'uploads/articles/campsite-jawa.jpg',
                'author'           => 'Andri Nugraha',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-22 days')),
                'meta_title'       => '5 Campsite Nyaman di Pulau Jawa untuk Pemula — Apex',
                'meta_description' => 'Rekomendasi campsite nyaman di Pulau Jawa untuk camping pertamamu, lengkap dengan tips dan checklist.',
            ],
            [
                'title'            => 'Mengenal Rafting: Level Arus dan Perlengkapan Keselamatan',
                'slug'             => 'mengenal-rafting-level-arus-dan-perlengkapan',
                'category'         => 'aktivitas',
                'excerpt'          => 'Sebelum menjajal jeram pertama, kenali dulu tingkat kesulitan arus dan perlengkapan yang melindungimu di sungai.',
                'content'          => <<<'HTML'
<p>Rafting adalah salah satu aktivitas outdoor paling seru dan mudah dinikmati. Kamu tidak perlu pengalaman khusus, tetapi tetap penting memahami arus sungai, perlengkapan, dan peran guide.</p>
<h2>Memahami tingkat kesulitan arus</h2>
<p>Arus sungai diklasifikasikan dari kelas I (sangat mudah) hingga kelas VI (sangat ekstrem dan hampir tidak mungkin dijelajahi). Rafting komersial untuk pemula biasanya berada di kelas I–III. Semakin tinggi kelasnya, semakin besar ombak dan semakin besar konsekuensi jika terjatuh.</p>
<h2>Perlengkapan wajib</h2>
<ul>
<li><strong>Life jacket:</strong> pelampung yang dipasang erat dan dikencangkan dengan benar.</li>
<li><strong>Helm:</strong> melindungi kepala dari batu dan dayung.</li>
<li><strong>Dayung:</strong> alat utama untuk mengarahkan perahu.</li>
<li><strong>Sepatu yang bisa basah:</strong> melindungi kaki dari batu tajam.</li>
<li><strong>Pakaian cepat kering:</strong> hindari katun yang menyerap air.</li>
</ul>
<h2>Peran guide</h2>
<p>Guide berada di buritan dan bertanggung jawab mengarahkan perahu. Dengarkan kode mereka: “maju”, “mundur”, “berhenti”, atau “turun”. Jika terjatuh, jangan panik; tarik kaki ke permukaan, hadap ke hilir, dan ikuti instruksi guide.</p>
<h2>Jangan bawa barang yang tidak perlu</h2>
<p>Ponsel, dompet, dan barang berharga sebaiknya dititipkan. Jika ingin mengambil foto, gunakan action camera yang diikat aman dan serahkan pada operator.</p>
<p>Dengan operator yang tepat, rafting bisa menjadi aktivitas yang aman dan menyenangkan untuk keluarga, tim, maupun teman. Selalu tanyakan standar keselamatan sebelum memilih paket.</p>
HTML,
                'image'            => 'uploads/articles/rafting-level-arus.jpg',
                'author'           => 'Bima Yudha',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-29 days')),
                'meta_title'       => 'Mengenal Rafting: Level Arus dan Perlengkapan Keselamatan',
                'meta_description' => 'Panduan dasar rafting: kelas arus, perlengkapan keselamatan wajib, dan tips mengikuti arung jeram pertama.',
            ],
            [
                'title'            => 'Cerita dari Ketinggian: Mengapa Kita Butuh Pergi ke Alam',
                'slug'             => 'cerita-dari-ketinggian-mengapa-kita-butuh-alam',
                'category'         => 'cerita',
                'excerpt'          => 'Bukan soal puncaknya. Ini tentang napas yang lebih lega, obrolan yang lebih jujur, dan diri sendiri yang perlahan kembali utuh.',
                'content'          => <<<'HTML'
<p>Ada momen sebelum matahari terbit di pegunungan, ketika semua orang berhenti bicara. Angin bertiup, langit berubah warna, dan untuk beberapa saat, tidak ada notifikasi, tenggat, atau daftar tugas yang harus diselesaikan.</p>
<p>Itulah bagian yang paling banyak orang cari tanpa bisa menyebutkannya.</p>
<h2>Alam memperlambat waktu</h2>
<p>Di kota, kita bergerak dari satu hal ke hal lain. Di gunung, satu-satunya agenda adalah melangkah, bernapas, dan sampai di titik berikutnya. Rutinitas sederhana ini membuat pikiran punya ruang untuk beristirahat.</p>
<h2>Kita bertemu orang sebagai manusia</h2>
<p>Tidak ada jabatan atau status di jalur pendakian. Semua orang berbagi camilan, saling menjaga, dan bercerita saat istirahat. Beberapa pertemanan terbaik justru dimulai ketika seseorang menawarkan air minum di tengah tanjakan.</p>
<h2>Kita belajar menerima ketidakpastian</h2>
<p>Cuaca tidak selalu sesuai rencana. Jalur bisa lebih panjang dari perkiraan. Latihan untuk menerima dan beradaptasi di alam ternyata membantu kita menghadapi ketidakpastian di kehidupan sehari-hari.</p>
<blockquote>Kadang kita tidak butuh jawaban. Kita hanya butuh tempat untuk menarik napas lebih dalam.</blockquote>
<p>Jadi, kapan terakhir kali kamu benar-benar keluar? Bukan untuk membuktikan sesuatu, tetapi untuk mengingat bahwa dunia jauh lebih besar dari layar yang kita pegang.</p>
<p>Kami akan senang menjadi bagian dari perjalananmu berikutnya.</p>
HTML,
                'image'            => 'uploads/articles/cerita-dari-ketinggian.jpg',
                'author'           => 'Nadia Sari',
                'status'           => 'published',
                'published_at'     => date('Y-m-d H:i:s', strtotime('-38 days')),
                'meta_title'       => 'Cerita dari Ketinggian: Mengapa Kita Butuh Pergi ke Alam',
                'meta_description' => 'Refleksi tentang arti pergi ke alam: memperlambat waktu, bertemu manusia, dan belajar menerima ketidakpastian.',
            ],
        ];

        foreach ($articles as $article) {
            $article['created_at'] = $now;
            $article['updated_at'] = $now;
            $this->db->table('articles')->insert($article);
        }
    }

    private function seedPortfolios(string $now): void
    {
        $portfolios = [
            [
                'title'            => 'Explore Camp Dieng 2026: Sunrise di Atas Awan',
                'slug'             => 'explore-camp-dieng-2026',
                'category'         => 'camping',
                'client'           => 'Apex Explore Community',
                'location'         => 'Dieng, Wonosobo, Jawa Tengah',
                'event_date'       => date('Y-m-d', strtotime('-34 days')),
                'excerpt'          => 'Camping komunitas dua hari satu malam untuk 32 peserta, lengkap dengan api unggun, sesi fotografi, dan sunrise di Bukit Sikunir.',
                'description'      => <<<'HTML'
<p>Explore Camp Dieng 2026 adalah program camping komunitas yang dirancang untuk peserta usia 18–35 tahun, banyak di antaranya baru pertama kali berkemah. Apex menangani perizinan, logistik, transportasi, konsumsi, dan seluruh rangkaian acara.</p>
<h2>Tantangan</h2>
<p>Cuaca Dieng pada malam hari turun mendekati 9°C dan sebagian peserta belum memiliki pengalaman camping di ketinggian. Tim perlu memastikan kenyamanan peserta tanpa mengurangi sensasi petualangan.</p>
<h2>Yang kami lakukan</h2>
<ul>
<li>Menyiapkan tenda double-layer, sleeping bag, dan matras untuk 32 peserta.</li>
<li>Membuat jadwal acara yang fleksibel terhadap perubahan cuaca.</li>
<li>Menempatkan dua pemandu dan satu tim medis di lokasi.</li>
<li>Mengadakan sesi api unggun, sharing circle, dan fotografi pagi.</li>
</ul>
<h2>Hasil</h2>
<p>Seluruh rangkaian acara berjalan sesuai rencana. Peserta memberikan rating kepuasan 4,9/5 dan 86% menyatakan ingin mengikuti program Apex berikutnya.</p>
HTML,
                'image'            => 'uploads/portfolios/explore-camp-dieng.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Explore Camp Dieng 2026 — Apex Event Organizer',
                'meta_description' => 'Studi kasus camping komunitas Apex di Dieng untuk 32 peserta: logistik, pemandu, api unggun, dan sunrise Sikunir.',
            ],
            [
                'title'            => 'Pendakian Bersama Komunitas Langkah Kaki',
                'slug'             => 'pendakian-komunitas-langkah-kaki',
                'category'         => 'hiking',
                'client'           => 'Komunitas Langkah Kaki',
                'location'         => 'Gunung Prau, Wonosobo',
                'event_date'       => date('Y-m-d', strtotime('-58 days')),
                'excerpt'          => 'Open trip pendakian Gunung Prau untuk 24 anggota komunitas, dengan pemandu lokal, porter, dan dokumentasi profesional.',
                'description'      => <<<'HTML'
<p>Komunitas Langkah Kaki ingin mengadakan pendakian rutin tahunan yang terasa berbeda. Apex membantu mengemas perjalanan 2D1N ke Gunung Prau dengan pengalaman yang aman, tertata, dan tetap dekat dengan alam.</p>
<h2>Ruang lingkup</h2>
<ul>
<li>Koordinasi izin dan registrasi pendakian untuk 24 peserta.</li>
<li>Transportasi pulang-pergi dari Yogyakarta.</li>
<li>Empat pemandu, dua porter, dan perlengkapan camping lengkap.</li>
<li>Dokumentasi foto dan video highlight kegiatan.</li>
</ul>
<h2>Hasil</h2>
<p>Peserta tiba di puncak tepat saat matahari terbit. Program ini menjadi agenda tahunan komunitas dan telah dikonfirmasi untuk diulang pada tahun berikutnya.</p>
HTML,
                'image'            => 'uploads/portfolios/pendakian-komunitas-prau.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Pendakian Komunitas Langkah Kaki — Apex',
                'meta_description' => 'Studi kasus pendakian Gunung Prau bersama Komunitas Langkah Kaki: 24 peserta, pemandu lokal, dan dokumentasi profesional.',
            ],
            [
                'title'            => 'Rafting Retreat Tim Nusantara Digital',
                'slug'             => 'rafting-retreat-nusantara-digital',
                'category'         => 'corporate',
                'client'           => 'PT Nusantara Digital',
                'location'         => 'Sungai Elo, Magelang',
                'event_date'       => date('Y-m-d', strtotime('-21 days')),
                'excerpt'          => 'Program retreat satu hari untuk 38 karyawan yang menggabungkan rafting, games kolaborasi, dan sesi refleksi tim.',
                'description'      => <<<'HTML'
<p>PT Nusantara Digital ingin mengadakan kegiatan tim yang menyegarkan setelah periode rilis produk yang padat. Mereka membutuhkan program satu hari yang menantang, aman, dan relevan dengan tujuan kolaborasi tim.</p>
<h2>Konsep acara</h2>
<p>Kami menggabungkan rafting di Sungai Elo dengan sesi debrief terstruktur setelah aktivitas. Setiap perahu terdiri dari peserta dari divisi berbeda untuk mendorong komunikasi lintas tim.</p>
<h2>Hasil</h2>
<ul>
<li>38 peserta terbagi dalam 6 perahu dengan guide bersertifikat.</li>
<li>Skor keterlibatan peserta 4,8/5 dari survei internal perusahaan.</li>
<li>Tim HR menjadikan program ini bagian dari agenda retreat tahunan.</li>
</ul>
HTML,
                'image'            => 'uploads/portfolios/rafting-retreat-nusantara.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Rafting Retreat Nusantara Digital — Apex',
                'meta_description' => 'Studi kasus corporate retreat PT Nusantara Digital: rafting di Sungai Elo untuk 38 peserta dan sesi kolaborasi tim.',
            ],
            [
                'title'            => 'Ekspedisi Rinjani: Misi 5 Hari 4 Malam',
                'slug'             => 'ekspedisi-rinjani-misi-5-hari',
                'category'         => 'ekspedisi',
                'client'           => 'Open Trip Apex',
                'location'         => 'Gunung Rinjani, Lombok, NTB',
                'event_date'       => date('Y-m-d', strtotime('-72 days')),
                'excerpt'          => 'Ekspedisi terbatas 12 pendaki melintasi Sembalun–Senaru, bermalam di Danau Segara Anak, dan menikmati sumber air panas alami.',
                'description'      => <<<'HTML'
<p>Ekspedisi Rinjani adalah program unggulan Apex untuk pendaki yang ingin naik level. Peserta dibatasi 12 orang agar rasio pendampingan tetap ideal dan pengalaman lebih personal.</p>
<h2>Persiapan</h2>
<p>Dua minggu sebelum keberangkatan, peserta mengikuti sesi online mengenai perlengkapan, manajemen energi, dan kebugaran. Tim juga melakukan pemeriksaan kesehatan pada hari kedatangan.</p>
<h2>Pelaksanaan</h2>
<ul>
<li>Rute Sembalun–Plawangan Sembalun–Danau Segara Anak–Plawangan Senaru.</li>
<li>Rasio peserta dan tim pendukung 1:2.</li>
<li>Peralatan gunung tinggi, makanan bergizi, dan pemeriksaan harian.</li>
<li>Pembersihan area camp sebelum meninggalkan lokasi.</li>
</ul>
<p>Seluruh peserta kembali dengan selamat dan program ini menjadi salah satu portofolio ekspedisi andalan Apex.</p>
HTML,
                'image'            => 'uploads/portfolios/ekspedisi-rinjani.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Ekspedisi Rinjani 5D4N — Apex Event Organizer',
                'meta_description' => 'Studi kasus ekspedisi Gunung Rinjani 5 hari 4 malam bersama Apex: 12 pendaki, rute Sembalun–Senaru, dan Danau Segara Anak.',
            ],
            [
                'title'            => 'Campfire Team Retreat Ruang Kerja Coworking',
                'slug'             => 'campfire-team-retreat-ruang-kerja',
                'category'         => 'team-building',
                'client'           => 'Ruang Kerja Coworking',
                'location'         => 'Kaliurang, Sleman, Yogyakarta',
                'event_date'       => date('Y-m-d', strtotime('-14 days')),
                'excerpt'          => 'Retreat dua hari untuk tim berjumlah 26 orang dengan permainan kolaborasi, api unggun, dan sesi perencanaan strategi di alam terbuka.',
                'description'      => <<<'HTML'
<p>Ruang Kerja Coworking membawa tim operasional dan komunitasnya ke Kaliurang untuk retreat dua hari. Tujuan utamanya adalah memperkuat komunikasi dan menyusun rencana kolaborasi kuartal berikutnya.</p>
<h2>Aktivitas</h2>
<ul>
<li>Ice breaking dan permainan komunikasi kelompok kecil.</li>
<li>Eksplorasi jalur alam sekitar dengan tantangan kolaboratif.</li>
<li>Makan malam barbeque dan sesi api unggun.</li>
<li>Workshop perencanaan yang difasilitasi tim Apex.</li>
</ul>
<h2>Hasil</h2>
<p>Tim menyelesaikan rencana kolaborasi kuartal berikutnya sebelum acara berakhir. Peserta menilai fasilitator, konsumsi, dan lokasi dengan rata-rata 4,9/5.</p>
HTML,
                'image'            => 'uploads/portfolios/campfire-retreat-ruang-kerja.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Campfire Team Retreat Ruang Kerja — Apex',
                'meta_description' => 'Studi kasus team retreat Ruang Kerja Coworking di Kaliurang: 26 peserta, permainan kolaborasi, api unggun, dan workshop.',
            ],
            [
                'title'            => 'Pendakian Gunung Gede Alumni Universitas',
                'slug'             => 'pendakian-gunung-gede-alumni-universitas',
                'category'         => 'hiking',
                'client'           => 'Ikatan Alumni Universitas',
                'location'         => 'Cibodas, Jawa Barat',
                'event_date'       => date('Y-m-d', strtotime('-95 days')),
                'excerpt'          => 'Reuni alumni di jalur pendakian Gunung Gede: 16 peserta, tiga hari dua malam, dan misi bersih jalur bersama.',
                'description'      => <<<'HTML'
<p>Ikatan Alumni Universitas ingin merayakan reuni dengan cara yang bermakna. Bersama Apex, mereka merancang pendakian 3D2N ke Gunung Gede via Cibodas yang juga memasukkan kegiatan bersih jalur.</p>
<h2>Detail program</h2>
<ul>
<li>16 peserta dengan empat pemandu dan dua porter.</li>
<li>Camp di Kandang Badak dan area Surya Kencana.</li>
<li>Aksi bersih jalur dengan membawa kembali sampah yang ditemukan.</li>
<li>Dokumentasi perjalanan dan foto bersama di puncak.</li>
</ul>
<p>Program berlangsung aman dan menjadi awal dari rencana trip alumni berikutnya ke destinasi baru.</p>
HTML,
                'image'            => 'uploads/portfolios/pendakian-gede-alumni.jpg',
                'status'           => 'published',
                'meta_title'       => 'Portofolio Pendakian Gunung Gede Alumni — Apex',
                'meta_description' => 'Studi kasus reuni alumni di Gunung Gede via Cibodas bersama Apex: 16 peserta, tiga hari dua malam, dan aksi bersih jalur.',
            ],
        ];

        foreach ($portfolios as $portfolio) {
            $portfolio['created_at'] = $now;
            $portfolio['updated_at'] = $now;
            $this->db->table('portfolios')->insert($portfolio);
        }
    }

    private function seedPages(string $now): void
    {
        $pages = [
            [
                'title'            => 'Tentang Kami',
                'slug'             => 'tentang-kami',
                'excerpt'          => 'Apex adalah rumah bagi mereka yang percaya bahwa petualangan mampu mengubah cara kita melihat dunia.',
                'content'          => <<<'HTML'
<p>Kami percaya bahwa setiap orang membutuhkan ruang untuk keluar dari rutinitas, bergerak, dan kembali merasa hidup. Apex Event Organizer berdiri pada 2019 dari sekelompok teman yang sering mendaki bersama dan mulai mengajak orang lain merasakan hal yang sama.</p>
<h2>Perjalanan yang kami rancang</h2>
<p>Hari ini, Apex telah memandu lebih dari 4.800 peserta ke berbagai destinasi luar ruang di Indonesia. Mulai dari pendakian pertama di Gunung Prau, camping keluarga di Dieng, rafting di Sungai Elo, hingga program team retreat untuk perusahaan.</p>
<p>Kami tidak ingin menjadi operator yang sekadar mengejar jumlah peserta. Kami lebih memilih kelompok kecil, pemandu yang benar-benar mengenal jalur, dan logistik yang layak. Bagi kami, pengalaman terbaik lahir dari perhatian pada detail kecil.</p>
<h2>Nilai yang selalu kami pegang</h2>
<ul>
<li><strong>Aman lebih dulu.</strong> Rencana yang realistis, perlengkapan yang layak, dan keputusan yang tidak mengorbankan keselamatan.</li>
<li><strong>Hormat pada alam.</strong> Setiap trip membawa prinsip Leave No Trace, menggunakan pemandu dan penyedia lokal, serta mengurangi sampah sekali pakai.</li>
<li><strong>Inklusif.</strong> Alam terbuka untuk siapa pun. Kami merancang trip yang bisa dinikmati pemula, keluarga, dan tim dengan kebutuhan berbeda.</li>
<li><strong>Bercerita.</strong> Kami menyiapkan momen untuk berhenti, bercermin, dan pulang dengan cerita yang bermakna.</li>
</ul>
<h2>Tim di balik perjalananmu</h2>
<p>Tim lapangan kami terdiri dari pemandu bersertifikat, porter lokal, fotografer, dan fasilitator outbound. Di balik layar, tim operasional memastikan izin, transportasi, akomodasi, dan kebutuhan khusus peserta sudah siap sebelum kamu berangkat.</p>
<h2>Mari berpetualang bersama</h2>
<p>Kalau kamu sedang mencari pengalaman outdoor yang dikelola dengan hati, kami siap membantu. Hubungi kami lewat WhatsApp dan ceritakan petualangan seperti apa yang sedang kamu bayangkan.</p>
HTML,
                'image'            => 'uploads/pages/tentang-kami.jpg',
                'status'           => 'published',
                'show_in_footer'   => 1,
                'meta_title'       => 'Tentang Apex Event Organizer',
                'meta_description' => 'Kenali Apex Event Organizer: tim yang merancang pengalaman outdoor aman, bermakna, dan bertanggung jawab sejak 2019.',
            ],
            [
                'title'            => 'Syarat & Ketentuan',
                'slug'             => 'syarat-dan-ketentuan',
                'excerpt'          => 'Ketentuan umum pemesanan, pembayaran, pembatalan, dan partisipasi dalam kegiatan Apex Event Organizer.',
                'content'          => <<<'HTML'
<p>Dokumen ini berlaku untuk seluruh pemesanan paket dan kegiatan yang diselenggarakan oleh Apex Event Organizer. Dengan melakukan pendaftaran, peserta dianggap telah membaca dan menyetujui ketentuan berikut.</p>
<h2>1. Pemesanan</h2>
<p>Pemesanan dianggap terkonfirmasi setelah peserta menerima konfirmasi tertulis dari tim Apex dan melakukan pembayaran sesuai instruksi. Kuota bersifat terbatas dan diberikan berdasarkan urutan konfirmasi.</p>
<h2>2. Pembayaran</h2>
<p>Setiap paket memiliki ketentuan pembayaran yang berbeda. Kecuali disepakati lain, pembayaran penuh dilakukan minimal 7 hari sebelum keberangkatan. Bukti pembayaran wajib dikirimkan ke admin.</p>
<h2>3. Pembatalan dan perubahan</h2>
<p>Pembatalan lebih dari 14 hari sebelum keberangkatan dikenakan biaya administrasi 10%. Pembatalan 7–14 hari sebelum keberangkatan dikenakan biaya 50%. Pembatalan kurang dari 7 hari tidak dapat direfund. Perubahan jadwal dapat dilakukan satu kali sesuai ketersediaan, dengan pemberitahuan minimal 7 hari sebelumnya.</p>
<h2>4. Keadaan di luar kendali</h2>
<p>Jika kegiatan dibatalkan karena kondisi alam, penutupan kawasan, atau keadaan darurat lain, Apex akan menawarkan penjadwalan ulang atau pengembalian dana setelah dikurangi biaya yang tidak dapat dikembalikan.</p>
<h2>5. Persyaratan peserta</h2>
<p>Peserta wajib berada dalam kondisi sehat, mengikuti briefing keselamatan, mematuhi arahan pemandu, dan tidak membawa barang terlarang. Peserta dengan kondisi medis tertentu wajib memberi tahu tim sebelum keberangkatan.</p>
<h2>6. Asuransi dan risiko</h2>
<p>Setiap paket yang mencantumkan asuransi akan mengikuti ketentuan polis yang berlaku. Aktivitas luar ruang memiliki risiko yang tidak sepenuhnya dapat dihilangkan. Peserta bertanggung jawab atas kepatuhan pada instruksi keselamatan.</p>
<h2>7. Dokumentasi</h2>
<p>Apex dapat menggunakan foto atau video dokumentasi kegiatan untuk keperluan promosi. Peserta yang tidak ingin tampil dapat menyampaikan preferensinya kepada tim kami.</p>
<p>Untuk pertanyaan mengenai ketentuan ini, hubungi <a href="mailto:halo@apexeventorganizer.id">halo@apexeventorganizer.id</a>.</p>
HTML,
                'image'            => null,
                'status'           => 'published',
                'show_in_footer'   => 1,
                'meta_title'       => 'Syarat & Ketentuan — Apex Event Organizer',
                'meta_description' => 'Ketentuan pemesanan, pembayaran, pembatalan, dan partisipasi kegiatan Apex Event Organizer.',
            ],
            [
                'title'            => 'Kebijakan Privasi',
                'slug'             => 'kebijakan-privasi',
                'excerpt'          => 'Bagaimana Apex Event Organizer mengumpulkan, menggunakan, dan melindungi data pribadi Anda.',
                'content'          => <<<'HTML'
<p>Apex Event Organizer menghormati privasi setiap pengunjung dan peserta. Kebijakan ini menjelaskan data yang kami kumpulkan serta cara kami menggunakannya.</p>
<h2>Data yang kami kumpulkan</h2>
<ul>
<li>Nama, alamat email, dan nomor telepon yang Anda kirimkan melalui formulir kontak.</li>
<li>Informasi yang diperlukan untuk proses pendaftaran kegiatan, seperti data kesehatan dan kontak darurat, jika Anda mendaftar sebagai peserta.</li>
<li>Data teknis dasar seperti jenis perangkat dan halaman yang dikunjungi untuk keperluan analitik.</li>
</ul>
<h2>Penggunaan data</h2>
<p>Data digunakan untuk menjawab pertanyaan, memproses pendaftaran, mengirim informasi terkait kegiatan, dan meningkatkan layanan. Kami tidak menjual data pribadi kepada pihak ketiga.</p>
<h2>Penyimpanan dan keamanan</h2>
<p>Kami membatasi akses terhadap data pribadi hanya kepada tim yang membutuhkannya. Data disimpan dalam sistem yang dilindungi dan hanya selama diperlukan untuk tujuan pengumpulan atau kewajiban hukum.</p>
<h2>Berbagi data</h2>
<p>Untuk menyelenggarakan kegiatan, data tertentu dapat dibagikan kepada penyedia layanan seperti transportasi, penginapan, atau pemandu lokal sejauh diperlukan. Mereka wajib menjaga kerahasiaan data tersebut.</p>
<h2>Hak Anda</h2>
<p>Anda dapat meminta akses, koreksi, atau penghapusan data pribadi dengan menghubungi kami di <a href="mailto:halo@apexeventorganizer.id">halo@apexeventorganizer.id</a>. Kami akan merespons dalam waktu yang wajar.</p>
<h2>Pembaruan</h2>
<p>Kebijakan ini dapat diperbarui dari waktu ke waktu. Versi terbaru selalu tersedia di halaman ini.</p>
HTML,
                'image'            => null,
                'status'           => 'published',
                'show_in_footer'   => 1,
                'meta_title'       => 'Kebijakan Privasi — Apex Event Organizer',
                'meta_description' => 'Kebijakan privasi Apex Event Organizer: data yang dikumpulkan, penggunaannya, dan hak Anda.',
            ],
        ];

        foreach ($pages as $page) {
            $page['created_at'] = $now;
            $page['updated_at'] = $now;
            $this->db->table('pages')->insert($page);
        }
    }
}
