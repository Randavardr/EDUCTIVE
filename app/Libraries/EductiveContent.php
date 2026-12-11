<?php

namespace App\Libraries;

/**
 * Static content repository for EDUCTIVE.
 *
 * All data is stored statically so the application runs and can be hosted
 * without any database server. Activity drafts and schedules are general
 * educational content based on initial observation and can be adjusted here
 * once partner hotel confirmation is available.
 */
class EductiveContent
{
    /**
     * Draft kids activities (general educational content, non-official).
     *
     * @return list<array<string, mixed>>
     */
    public static function activities(): array
    {
        return [
            [
                'id'             => 'mewarnai-pontianak',
                'title'          => 'Mewarnai Ceria & Ikon Pontianak',
                'category'       => 'Seni & Kreativitas',
                'time_slot'      => 'Pagi • 08.30 – 09.15 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '🖍️',
                'tone'           => 'coral',
                'summary'        => 'Mengenal warna dan melatih imajinasi dengan mewarnai gambar kamar ceria, Perahu Kapuas, dan Tugu Khatulistiwa.',
                'narration'      => 'Mewarnai Ceria dan Ikon Pontianak. Anak-anak dapat memilih warna favorit untuk mewarnai gambar kamar ceria, perahu Sungai Kapuas, dan Tugu Khatulistiwa.',
                'game_route'     => 'games/coloring',
                'game_label'     => 'Coba Mewarnai',
            ],
            [
                'id'             => 'senam-pagi-ceria',
                'title'          => 'Gerak & Senam Pagi Anak',
                'category'       => 'Gerak & Kebugaran',
                'time_slot'      => 'Pagi • 09.15 – 09.45 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '🤸',
                'tone'           => 'sun',
                'summary'        => 'Peregangan ringan dan gerak berirama untuk menyegarkan tubuh sebelum memulai aktivitas bermain sepanjang hari.',
                'narration'      => 'Gerak dan Senam Pagi Anak. Kegiatan peregangan ringan yang menyenangkan agar tubuh tetap sehat dan bersemangat.',
                'game_route'     => null,
                'game_label'     => null,
            ],
            [
                'id'             => 'jelajah-khatulistiwa',
                'title'          => 'Cerita Mini Pontianak & Kapuas',
                'category'       => 'Wawasan Daerah',
                'time_slot'      => 'Pagi • 10.00 – 10.45 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '🧭',
                'tone'           => 'sky',
                'summary'        => 'Mengenal keunikan Kota Pontianak sebagai Kota Khatulistiwa serta kisah Sungai Kapuas dengan cara yang mudah dipahami anak.',
                'narration'      => 'Cerita Mini Pontianak dan Kapuas. Yuk mengenal keunikan Tugu Khatulistiwa nol derajat dan Sungai Kapuas di Kota Pontianak.',
                'game_route'     => 'games/quiz',
                'game_label'     => 'Ikut Kuis',
            ],
            [
                'id'             => 'pilah-sampah-hijau',
                'title'          => 'Aksi Pilah Sampah Ceria',
                'category'       => 'Peduli Lingkungan',
                'time_slot'      => 'Siang • 11.00 – 11.45 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '♻️',
                'tone'           => 'mint',
                'summary'        => 'Belajar membedakan sampah organik, anorganik, kertas, dan B3 agar lingkungan kamar, taman, dan area bermain tetap bersih.',
                'narration'      => 'Aksi Pilah Sampah Ceria. Anak belajar membedakan sampah organik, anorganik, kertas, dan sampah berbahaya supaya lingkungan tetap bersih.',
                'game_route'     => 'games/waste',
                'game_label'     => 'Main Pilah Sampah',
            ],
            [
                'id'             => 'susun-puzzle-seru',
                'title'          => 'Tantangan Susun Puzzle',
                'category'       => 'Logika Visual',
                'time_slot'      => 'Siang • 13.30 – 14.15 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '🧩',
                'tone'           => 'violet',
                'summary'        => 'Menyusun potongan gambar bertema EDUCTIVE dan ikon Kota Pontianak untuk melatih ketelitian dan konsentrasi.',
                'narration'      => 'Tantangan Susun Puzzle. Latih ketelitianmu dengan menyusun potongan gambar hingga menjadi gambar yang utuh.',
                'game_route'     => 'games/puzzle',
                'game_label'     => 'Main Puzzle',
            ],
            [
                'id'             => 'etika-ruang-bersama',
                'title'          => 'Belajar Etika & Sopan Santun',
                'category'       => 'Karakter & Etika',
                'time_slot'      => 'Sore • 14.30 – 15.15 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '🤝',
                'tone'           => 'sky',
                'summary'        => 'Mengenal kebiasaan baik saat berada di ruang bersama, seperti berjalan tenang di lorong, mengantre, dan merapikan mainan.',
                'narration'      => 'Belajar Etika dan Sopan Santun. Biasakan berbicara ramah, berjalan tenang di lorong, dan merapikan mainan setelah bermain.',
                'game_route'     => 'games/quiz',
                'game_label'     => 'Uji di Kuis',
            ],
            [
                'id'             => 'kreasi-lipat-kertas',
                'title'          => 'Kreasi Origami & Kertas',
                'category'       => 'Kerajinan Tangan',
                'time_slot'      => 'Sore • 15.30 – 16.15 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '⛵',
                'tone'           => 'sun',
                'summary'        => 'Melipat kertas menjadi bentuk perahu, bintang, atau topi kecil untuk melatih kesabaran dan keterampilan motorik halus.',
                'narration'      => 'Kreasi Origami dan Kertas. Anak dapat berlatih melipat kertas menjadi perahu atau bintang untuk melatih ketelitian tangan.',
                'game_route'     => null,
                'game_label'     => null,
            ],
            [
                'id'             => 'kuis-pintar-eductive',
                'title'          => 'Kuis Pintar Tiga Tingkat',
                'category'       => 'Edukasi Interaktif',
                'time_slot'      => 'Sore • 16.30 – 17.15 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '❓',
                'tone'           => 'coral',
                'summary'        => 'Permainan tanya jawab seru dengan level Mudah, Sedang, dan Sulit seputar kebersihan, etika, dan Kota Pontianak.',
                'narration'      => 'Kuis Pintar Tiga Tingkat. Pilih level Mudah, Sedang, atau Sulit dan jawab pertanyaan singkat dengan gembira.',
                'game_route'     => 'games/quiz',
                'game_label'     => 'Mulai Kuis',
            ],
            [
                'id'             => 'pojok-dongeng-sore',
                'title'          => 'Pojok Cerita & Persahabatan',
                'category'       => 'Literasi Anak',
                'time_slot'      => 'Malam • 19.00 – 19.45 (Draf)',
                'age_range'      => '6 – 12 Tahun',
                'icon'           => '📖',
                'tone'           => 'mint',
                'summary'        => 'Membaca atau mendengarkan cerita pendek bernuansa ramah anak tentang berbagi, menjaga alam, dan menghargai sesama.',
                'narration'      => 'Pojok Cerita dan Persahabatan. Waktu tenang mendengarkan kisah seru tentang berbagi dan menjaga kebersihan bersama teman.',
                'game_route'     => null,
                'game_label'     => null,
            ],
        ];
    }

    /**
     * General play tips (educational guide, not official hotel rules).
     *
     * @return list<array<string, string>>
     */
    public static function playTips(): array
    {
        return [
            [
                'icon' => '😊',
                'title' => 'Bermain dengan Gembira',
                'desc'  => 'Setiap permainan di EDUCTIVE dibuat untuk belajar sambil bersenang-senang tanpa takut salah.',
            ],
            [
                'icon' => '🧹',
                'title' => 'Jaga Kebersihan Bersama',
                'desc'  => 'Biasakan membuang sampah pada tempatnya dan merapikan mainan setelah selesai bermain.',
            ],
            [
                'icon' => '👨‍👩‍👧',
                'title' => 'Didampingi Orang Tua',
                'desc'  => 'Anak dapat bermain mandiri maupun bersama orang tua sebagai pengisi waktu berkualitas.',
            ],
            [
                'icon' => '🔊',
                'title' => 'Audio Opsional',
                'desc'  => 'Suara dan narasi dapat dimatikan kapan saja lewat tombol Suara, dan seluruh teks tetap terbaca.',
            ],
        ];
    }

    /**
     * Chibi customization catalog matching chibi-pixel.js codes.
     *
     * @return array<string, mixed>
     */
    public static function avatarCatalog(): array
    {
        return [
            'defaults' => [
                'gender'     => 'boy',
                'hat_code'   => 'hat_none',
                'hair_style' => 'hair_short',
                'hair_color' => '#3B2F2F',
                'shirt_code' => 'shirt_eductive',
                'pants_code' => 'pants_sunny',
                'shoes_code' => 'shoes_red',
                'skin_tone'  => '#FFD4B2',
            ],
            'genderPresets' => [
                'boy' => [
                    'label'      => 'Laki-laki',
                    'hair_style' => 'hair_short',
                    'shirt_code' => 'shirt_eductive',
                    'pants_code' => 'pants_sunny',
                    'shoes_code' => 'shoes_red',
                    'hat_code'   => 'hat_none',
                ],
                'girl' => [
                    'label'      => 'Perempuan',
                    'hair_style' => 'hair_pigtails',
                    'shirt_code' => 'shirt_insang',
                    'pants_code' => 'pants_skirt',
                    'shoes_code' => 'shoes_white',
                    'hat_code'   => 'hat_none',
                ],
            ],
            'skinTones' => [
                ['hex' => '#FFE0BD', 'name' => 'Cerah Hangat'],
                ['hex' => '#FFD4B2', 'name' => 'Kuning Langsat'],
                ['hex' => '#F1C27D', 'name' => 'Sawo Cerah'],
                ['hex' => '#C68642', 'name' => 'Sawo Matang'],
                ['hex' => '#8D5524', 'name' => 'Cokelat Manis'],
            ],
            'hairColors' => [
                ['hex' => '#3B2F2F', 'name' => 'Cokelat Tua'],
                ['hex' => '#1E293B', 'name' => 'Hitam Arang'],
                ['hex' => '#92400E', 'name' => 'Kastanye'],
                ['hex' => '#B47B38', 'name' => 'Karamel'],
                ['hex' => '#6D4C9E', 'name' => 'Ungu Lembut'],
            ],
            'items' => [
                'hair' => [
                    ['code' => 'hair_short',    'name' => 'Pendek Rapi'],
                    ['code' => 'hair_spiky',    'name' => 'Jambul Ceria'],
                    ['code' => 'hair_sidepart', 'name' => 'Belah Samping'],
                    ['code' => 'hair_curly',    'name' => 'Ikal Lembut'],
                    ['code' => 'hair_bob',      'name' => 'Bob Manis'],
                    ['code' => 'hair_pigtails', 'name' => 'Kuncir Dua'],
                    ['code' => 'hair_ponytail', 'name' => 'Kuncir Belakang'],
                    ['code' => 'hair_long',     'name' => 'Panjang Lurus'],
                ],
                'hat' => [
                    ['code' => 'hat_none',      'name' => 'Tanpa Topi'],
                    ['code' => 'hat_cap',       'name' => 'Topi Biru'],
                    ['code' => 'hat_sun',       'name' => 'Topi Pantai'],
                    ['code' => 'hat_chef',      'name' => 'Topi Koki Cilik'],
                    ['code' => 'hat_crown',     'name' => 'Mahkota Bintang'],
                    ['code' => 'hat_cat',       'name' => 'Bando Kucing'],
                    ['code' => 'hat_propeller', 'name' => 'Topi Baling'],
                    ['code' => 'hat_explorer',  'name' => 'Topi Rimba'],
                ],
                'shirt' => [
                    ['code' => 'shirt_eductive', 'name' => 'Kaos EDUCTIVE'],
                    ['code' => 'shirt_insang',   'name' => 'Baju Corak Insang'],
                    ['code' => 'shirt_sailor',   'name' => 'Kaos Pelaut Kapuas'],
                    ['code' => 'shirt_explorer', 'name' => 'Rompi Penjelajah'],
                    ['code' => 'shirt_rainbow',  'name' => 'Sweter Pelangi'],
                    ['code' => 'shirt_star',     'name' => 'Jaket Bintang'],
                    ['code' => 'shirt_dino',     'name' => 'Kaos Dino Sage'],
                    ['code' => 'shirt_overall',  'name' => 'Baju Terusan Ceria'],
                ],
                'pants' => [
                    ['code' => 'pants_sunny',  'name' => 'Celana Biru'],
                    ['code' => 'pants_khaki',  'name' => 'Celana Khaki'],
                    ['code' => 'pants_coral',  'name' => 'Celana Koral'],
                    ['code' => 'pants_mint',   'name' => 'Celana Sage'],
                    ['code' => 'pants_denim',  'name' => 'Celana Denim'],
                    ['code' => 'pants_violet', 'name' => 'Celana Lavender'],
                    ['code' => 'pants_skirt',  'name' => 'Rok Lipit Ceria'],
                ],
                'shoes' => [
                    ['code' => 'shoes_red',    'name' => 'Sepatu Koral'],
                    ['code' => 'shoes_white',  'name' => 'Sepatu Putih'],
                    ['code' => 'shoes_sandal', 'name' => 'Sandal Biru'],
                    ['code' => 'shoes_boots',  'name' => 'Sepatu Bot'],
                    ['code' => 'shoes_yellow', 'name' => 'Sneakers Oker'],
                    ['code' => 'shoes_mint',   'name' => 'Sepatu Sage'],
                    ['code' => 'shoes_violet', 'name' => 'Sepatu Bintang'],
                ],
            ],
        ];
    }

    /**
     * Coloring SVG templates (title kept strictly outside the SVG canvas).
     *
     * @return list<array<string, string>>
     */
    public static function coloringTemplates(): array
    {
        return [
            [
                'id'         => 'kamar-eductive',
                'title'      => 'Kamar Ceria EDUCTIVE',
                'asset_path' => 'assets/svg/coloring/kamar-eductive.svg',
            ],
            [
                'id'         => 'perahu-kapuas',
                'title'      => 'Perahu Wisata Sungai Kapuas',
                'asset_path' => 'assets/svg/coloring/perahu-kapuas.svg',
            ],
            [
                'id'         => 'tugu-khatulistiwa',
                'title'      => 'Tugu Khatulistiwa Pontianak',
                'asset_path' => 'assets/svg/coloring/tugu-khatulistiwa.svg',
            ],
        ];
    }

    /**
     * Puzzle image templates.
     *
     * @return list<array<string, mixed>>
     */
    public static function puzzleTemplates(): array
    {
        return [
            [
                'id'         => 'puzzle-hotel',
                'title'      => 'Area Bermain EDUCTIVE',
                'asset_path' => 'assets/svg/puzzle/puzzle-hotel.svg',
                'grid_size'  => 3,
            ],
            [
                'id'         => 'puzzle-kapuas',
                'title'      => 'Perahu Sungai Kapuas',
                'asset_path' => 'assets/svg/puzzle/puzzle-kapuas.svg',
                'grid_size'  => 3,
            ],
            [
                'id'         => 'puzzle-tugu',
                'title'      => 'Tugu Khatulistiwa',
                'asset_path' => 'assets/svg/puzzle/puzzle-tugu.svg',
                'grid_size'  => 3,
            ],
        ];
    }

    /**
     * Quiz bank grouped into 3 difficulty levels (Mudah, Sedang, Sulit).
     *
     * @return array<string, list<array<string, mixed>>>
     */
    public static function quizQuestions(): array
    {
        return [
            'easy' => [
                [
                    'id'       => 'e1',
                    'question' => 'Di kota manakah Tugu Khatulistiwa berada?',
                    'options'  => ['A' => 'Kota Pontianak', 'B' => 'Kota Bandung', 'C' => 'Kota Surabaya', 'D' => 'Kota Malang'],
                    'correct'  => 'A',
                    'points'   => 10,
                    'feedback' => 'Tugu Khatulistiwa adalah ikon terkenal di Kota Pontianak, Kalimantan Barat.',
                ],
                [
                    'id'       => 'e2',
                    'question' => 'Apa warna tempat sampah untuk sisa buah dan daun?',
                    'options'  => ['A' => 'Hijau (Organik)', 'B' => 'Ungu', 'C' => 'Hitam Pekat', 'D' => 'Merah Muda'],
                    'correct'  => 'A',
                    'points'   => 10,
                    'feedback' => 'Tempat sampah hijau digunakan untuk sampah organik seperti kulit buah dan daun.',
                ],
                [
                    'id'       => 'e3',
                    'question' => 'Setelah selesai bermain balok atau puzzle, apa yang sebaiknya kita lakukan?',
                    'options'  => ['A' => 'Membiarkannya berantakan', 'B' => 'Merapikannya kembali ke tempatnya', 'C' => 'Menyembunyikannya di kolong', 'D' => 'Langsung berlari pergi'],
                    'correct'  => 'B',
                    'points'   => 10,
                    'feedback' => 'Merapikan mainan membuat ruang bermain tetap rapi dan nyaman untuk teman lain.',
                ],
                [
                    'id'       => 'e4',
                    'question' => 'Sungai besar yang melintasi Kota Pontianak bernama sungai...',
                    'options'  => ['A' => 'Sungai Musi', 'B' => 'Sungai Mahakam', 'C' => 'Sungai Kapuas', 'D' => 'Sungai Bengawan Solo'],
                    'correct'  => 'C',
                    'points'   => 10,
                    'feedback' => 'Sungai Kapuas adalah sungai terpanjang di Indonesia yang mengalir melalui Pontianak.',
                ],
                [
                    'id'       => 'e5',
                    'question' => 'Saat berjalan di lorong penginapan atau ruang umum, sikap yang baik adalah...',
                    'options'  => ['A' => 'Berteriak keras', 'B' => 'Berlari kencang sambil mendorong', 'C' => 'Berjalan tenang dan sopan', 'D' => 'Mengetuk semua pintu kamar'],
                    'correct'  => 'C',
                    'points'   => 10,
                    'feedback' => 'Berjalan tenang menjaga kenyamanan tamu lain yang sedang beristirahat.',
                ],
            ],
            'medium' => [
                [
                    'id'       => 'm1',
                    'question' => 'Botol plastik bekas dan kaleng minuman sebaiknya dimasukkan ke tempat sampah...',
                    'options'  => ['A' => 'Organik', 'B' => 'Anorganik / Daur Ulang', 'C' => 'Sisa Makanan', 'D' => 'Kolam Air'],
                    'correct'  => 'B',
                    'points'   => 15,
                    'feedback' => 'Botol plastik dan kaleng termasuk sampah anorganik yang bisa didaur ulang.',
                ],
                [
                    'id'       => 'm2',
                    'question' => 'Garis khatulistiwa yang melewati Kota Pontianak berada pada garis lintang...',
                    'options'  => ['A' => '0 derajat', 'B' => '45 derajat', 'C' => '90 derajat', 'D' => '180 derajat'],
                    'correct'  => 'A',
                    'points'   => 15,
                    'feedback' => 'Garis khatulistiwa berada tepat di posisi 0° yang membelah bumi utara dan selatan.',
                ],
                [
                    'id'       => 'm3',
                    'question' => 'Jika kita ingin mencoba permainan di ruang bermain bersama teman baru, kita sebaiknya...',
                    'options'  => ['A' => 'Merebut mainan teman', 'B' => 'Mengantre dan bergantian dengan ramah', 'C' => 'Menangis keras', 'D' => 'Mengambil semua mainan'],
                    'correct'  => 'B',
                    'points'   => 15,
                    'feedback' => 'Mengantre dan bergantian membuat suasana bermain jadi rukun dan menyenangkan.',
                ],
                [
                    'id'       => 'm4',
                    'question' => 'Baterai bekas mainan dan lampu pecah termasuk kategori sampah...',
                    'options'  => ['A' => 'Organik', 'B' => 'B3 (Bahan Berbahaya & Beracun)', 'C' => 'Kompos Taman', 'D' => 'Kertas Lipat'],
                    'correct'  => 'B',
                    'points'   => 15,
                    'feedback' => 'Baterai dan lampu mengandung bahan khusus sehingga perlu dipisah ke kategori B3.',
                ],
                [
                    'id'       => 'm5',
                    'question' => 'Apa manfaat mengikuti kegiatan mewarnai dan menyusun puzzle untuk anak?',
                    'options'  => ['A' => 'Membuat cepat mengantuk saja', 'B' => 'Melatih kreativitas, warna, dan ketelitian', 'C' => 'Membuat kamar kotor', 'D' => 'Tidak ada manfaatnya'],
                    'correct'  => 'B',
                    'points'   => 15,
                    'feedback' => 'Mewarnai melatih kreativitas warna, sedangkan puzzle melatih logika dan ketelitian.',
                ],
            ],
            'hard' => [
                [
                    'id'       => 'h1',
                    'question' => 'Mengapa sampah organik seperti kulit pisang dipisahkan dari plastik?',
                    'options'  => [
                        'A' => 'Karena organik mudah membusuk dan dapat diolah menjadi kompos',
                        'B' => 'Karena plastik bisa dimakan ikan',
                        'C' => 'Supaya tempat sampah terlihat penuh',
                        'D' => 'Karena warnanya sama saja',
                    ],
                    'correct'  => 'A',
                    'points'   => 20,
                    'feedback' => 'Sampah organik cepat terurai menjadi kompos, sedangkan plastik perlu didaur ulang terpisah.',
                ],
                [
                    'id'       => 'h2',
                    'question' => 'Kain tradisional khas Kota Pontianak yang bercorak garis warna-warni cerah dikenal sebagai...',
                    'options'  => ['A' => 'Kain Corak Insang', 'B' => 'Kain Ulos', 'C' => 'Kain Sasirangan', 'D' => 'Kain Songket Palembang'],
                    'correct'  => 'A',
                    'points'   => 20,
                    'feedback' => 'Kain Corak Insang adalah kain tenun khas Pontianak dengan motif menyerupai insang ikan.',
                ],
                [
                    'id'       => 'h3',
                    'question' => 'Jika kamu melihat keran air di kamar atau wastafel masih menetes setelah dipakai, tindakan terbaik adalah...',
                    'options'  => [
                        'A' => 'Membiarkannya terus mengalir',
                        'B' => 'Memastikan keran ditutup rapat untuk menghemat air',
                        'C' => 'Menutupnya dengan tisu',
                        'D' => 'Meninggalkannya begitu saja',
                    ],
                    'correct'  => 'B',
                    'points'   => 20,
                    'feedback' => 'Menutup keran rapat membantu menghemat air bersih dan menjaga lingkungan.',
                ],
                [
                    'id'       => 'h4',
                    'question' => 'Peristiwa alam unik di Tugu Khatulistiwa saat matahari tepat berada di atas garis khatulistiwa disebut...',
                    'options'  => ['A' => 'Gerhana Bulan', 'B' => 'Titik Kulminasi Matahari', 'C' => 'Pasang Surut', 'D' => 'Hujan Meteor'],
                    'correct'  => 'B',
                    'points'   => 20,
                    'feedback' => 'Saat titik kulminasi matahari di Pontianak, bayangan benda tegak tampak menghilang sejenak.',
                ],
                [
                    'id'       => 'h5',
                    'question' => 'Dalam aplikasi edukasi EDUCTIVE, mengapa kita diajak mencoba berbagai mini-game setelah memilih karakter?',
                    'options'  => [
                        'A' => 'Untuk belajar sambil bermain secara interaktif dan mandiri',
                        'B' => 'Untuk membuat akun media sosial',
                        'C' => 'Untuk memesan kamar secara langsung',
                        'D' => 'Agar lupa merapikan mainan',
                    ],
                    'correct'  => 'A',
                    'points'   => 20,
                    'feedback' => 'EDUCTIVE dirancang sebagai media belajar dan bermain interaktif yang ramah anak.',
                ],
            ],
        ];
    }

    /**
     * Waste sorting game categories (4 color-coded kid-friendly bins).
     *
     * @return list<array<string, string>>
     */
    public static function wasteBins(): array
    {
        return [
            [
                'id'      => 'organic',
                'name'    => 'Organik',
                'color'   => 'Hijau',
                'icon'    => '🍏',
                'desc'    => 'Sisa makanan, buah, sayur, dan daun kering',
                'example' => 'Contoh: kulit pisang, sisa roti, daun gugur',
            ],
            [
                'id'      => 'inorganic',
                'name'    => 'Anorganik',
                'color'   => 'Kuning',
                'icon'    => '🧴',
                'desc'    => 'Plastik, kaleng logam, dan kemasan minuman',
                'example' => 'Contoh: botol plastik, kaleng, sedotan',
            ],
            [
                'id'      => 'paper',
                'name'    => 'Kertas',
                'color'   => 'Biru',
                'icon'    => '📦',
                'desc'    => 'Kardus, koran, buku bekas, dan kertas lipat',
                'example' => 'Contoh: kardus bekas, koran lama, kotak susu',
            ],
            [
                'id'      => 'hazardous',
                'name'    => 'B3 / Khusus',
                'color'   => 'Merah',
                'icon'    => '🔋',
                'desc'    => 'Benda berbahaya, baterai, lampu, dan kaca tajam',
                'example' => 'Contoh: baterai bekas, bohlam, pecahan kaca',
            ],
        ];
    }

    /**
     * Waste sorting game items (Organik, Anorganik, Kertas, B3).
     *
     * @return list<array<string, string>>
     */
    public static function wasteItems(): array
    {
        return [
            ['id' => 'w1',  'name' => 'Kulit Pisang',        'icon' => '🍌', 'category' => 'organic',   'hint' => 'Kulit buah mudah membusuk menjadi kompos, jadi tempat yang tepat adalah Organik (Hijau).'],
            ['id' => 'w2',  'name' => 'Kulit Semangka',      'icon' => '🍉', 'category' => 'organic',   'hint' => 'Sisa buah semangka berasal dari alam, masukkan ke tempat sampah Organik (Hijau).'],
            ['id' => 'w3',  'name' => 'Daun Kering',         'icon' => '🍂', 'category' => 'organic',   'hint' => 'Daun gugur dari taman bisa diolah jadi kompos di tempat sampah Organik (Hijau).'],
            ['id' => 'w4',  'name' => 'Sisa Roti',           'icon' => '🍞', 'category' => 'organic',   'hint' => 'Sisa makanan mudah terurai sehingga masuk ke tempat sampah Organik (Hijau).'],
            ['id' => 'w5',  'name' => 'Tulang Ikan',         'icon' => '🐟', 'category' => 'organic',   'hint' => 'Sisa makanan dapur seperti tulang ikan termasuk kategori Organik (Hijau).'],
            ['id' => 'w6',  'name' => 'Cangkang Telur',      'icon' => '🥚', 'category' => 'organic',   'hint' => 'Cangkang telur bisa dijadikan pupuk alami di tempat sampah Organik (Hijau).'],

            ['id' => 'w7',  'name' => 'Botol Plastik',       'icon' => '🧴', 'category' => 'inorganic', 'hint' => 'Botol plastik sulit terurai dan bisa didaur ulang, masukkan ke Anorganik (Kuning).'],
            ['id' => 'w8',  'name' => 'Kaleng Minuman',      'icon' => '🥫', 'category' => 'inorganic', 'hint' => 'Kaleng logam bekas minuman masuk ke tempat sampah Anorganik (Kuning).'],
            ['id' => 'w9',  'name' => 'Gelas Plastik',       'icon' => '🥤', 'category' => 'inorganic', 'hint' => 'Gelas plastik minuman bisa didaur ulang lewat tempat sampah Anorganik (Kuning).'],
            ['id' => 'w10', 'name' => 'Sedotan Plastik',     'icon' => '🧋', 'category' => 'inorganic', 'hint' => 'Benda berbahan plastik ringan masuk ke tempat sampah Anorganik (Kuning).'],
            ['id' => 'w11', 'name' => 'Bungkus Camilan',     'icon' => '🍬', 'category' => 'inorganic', 'hint' => 'Kemasan plastik camilan tidak mudah hancur di tanah, masukkan ke Anorganik (Kuning).'],
            ['id' => 'w12', 'name' => 'Tutup Botol Logam',   'icon' => '🪙', 'category' => 'inorganic', 'hint' => 'Tutup botol logam atau plastik masuk ke kategori Anorganik (Kuning).'],

            ['id' => 'w13', 'name' => 'Kardus Bekas',        'icon' => '📦', 'category' => 'paper',     'hint' => 'Kardus bersih berbahan kertas tebal, cocok dimasukkan ke tempat sampah Kertas (Biru).'],
            ['id' => 'w14', 'name' => 'Koran Lama',          'icon' => '📰', 'category' => 'paper',     'hint' => 'Koran bekas dapat didaur ulang menjadi kertas baru di kategori Kertas (Biru).'],
            ['id' => 'w15', 'name' => 'Buku Tulis Bekas',    'icon' => '📓', 'category' => 'paper',     'hint' => 'Halaman buku tulis yang sudah tidak dipakai masuk ke tempat sampah Kertas (Biru).'],
            ['id' => 'w16', 'name' => 'Kertas Lipat Sisa',   'icon' => '📄', 'category' => 'paper',     'hint' => 'Potongan kertas origami atau gambar masuk ke tempat sampah Kertas (Biru).'],
            ['id' => 'w17', 'name' => 'Kotak Susu Kertas',   'icon' => '🧃', 'category' => 'paper',     'hint' => 'Kemasan karton minuman yang sudah kosong masuk ke tempat sampah Kertas (Biru).'],

            ['id' => 'w18', 'name' => 'Baterai Bekas',       'icon' => '🔋', 'category' => 'hazardous', 'hint' => 'Baterai mengandung bahan kimia khusus, jadi harus dipisah ke tempat sampah B3 (Merah).'],
            ['id' => 'w19', 'name' => 'Lampu Bekas',         'icon' => '💡', 'category' => 'hazardous', 'hint' => 'Bohlam lampu mudah pecah dan berzat khusus, masukkan ke tempat sampah B3 (Merah).'],
            ['id' => 'w20', 'name' => 'Kaleng Semprot',      'icon' => '🧯', 'category' => 'hazardous', 'hint' => 'Kaleng semprotan bertekanan termasuk bahan khusus yang masuk ke B3 (Merah).'],
            ['id' => 'w21', 'name' => 'Pecahan Kaca',        'icon' => '🪟', 'category' => 'hazardous', 'hint' => 'Pecahan kaca tajam berbahaya jika tercampur, masukkan ke tempat sampah B3 (Merah).'],
            ['id' => 'w22', 'name' => 'Obat Kedaluwarsa',    'icon' => '💊', 'category' => 'hazardous', 'hint' => 'Sisa obat tidak boleh dibuang sembarangan dan harus masuk ke tempat sampah B3 (Merah).'],
        ];
    }
}
